
<?php

session_start();

// Protect the page
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../php/db.php";



// Search and unread message filters
$search = trim($_GET["search"] ?? "");
$showUnread = isset($_GET["unread"]) && $_GET["unread"] === "1";

// Build database filters
$conditions = [];
$params = [];

if ($search !== "") {
    $conditions[] = "(name LIKE :name OR email LIKE :email OR subject LIKE :subject)";
    $searchTerm = "%" . $search . "%";

    $params[":name"] = $searchTerm;
    $params[":email"] = $searchTerm;
    $params[":subject"] = $searchTerm;
}

if ($showUnread) {
    $conditions[] = "is_read = 0";
}

$whereSQL = count($conditions) > 0
    ? " WHERE " . implode(" AND ", $conditions)
    : "";

// Pagination settings
$limit = 10;
$page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

// Count matching messages
$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM contact_messages" . $whereSQL
);
$countStmt->execute($params);

$totalMessages = (int) $countStmt->fetchColumn();

// Calculate pages
$totalPages = max(1, (int) ceil($totalMessages / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

// Retrieve messages
$stmt = $pdo->prepare(
    "SELECT id, name, email, subject, created_at, is_read
     FROM contact_messages"
    . $whereSQL .
    " ORDER BY created_at DESC
      LIMIT :limit OFFSET :offset"
);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);

$stmt->execute();
$messages = $stmt->fetchAll();


// Create a security token for delete requests
if (empty($_SESSION["delete_token"])) {
    $_SESSION["delete_token"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Messages | MyPortfolio</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <header class="admin-header">

        <a href="dashboard.php" class="admin-logo">
            MyPortfolio Admin
        </a>

        <nav class="admin-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="messages.php">Messages</a>
            <a href="logout.php">Logout</a>
        </nav>

    </header>

    <main class="admin-main">

        <section class="welcome-section">

            <h1>Contact Messages</h1>

            <p>
                View and manage messages submitted by your portfolio visitors.
            </p>

        </section>

        <section class="recent-section">
            <?php if (isset($_GET["deleted"])): ?>

    <p class="success-message">
        Message deleted successfully.
    </p>

   <?php endif; ?>

            <div class="section-heading">

                <h2><?= $showUnread ? "Unread Messages" : "All Messages" ?></h2>

                <span>
                   Total: <?= $totalMessages ?> messages
                </span>

            </div>
           
<form method="GET" action="messages.php" class="search-form">

    <input
        type="search"
        name="search"
        placeholder="Search by name, email, or subject..."
        value="<?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?>"
    >

    <?php if ($showUnread): ?>
        <input type="hidden" name="unread" value="1">
    <?php endif; ?>

    <button type="submit">Search</button>

    <a href="messages.php" class="clear-search">Clear</a>

    <?php if ($showUnread): ?>
        <a href="messages.php" class="clear-search">All Messages</a>
    <?php else: ?>
        <a href="messages.php?unread=1" class="clear-search">Show Unread</a>
    <?php endif; ?>

   </form>

   <?php if (count($messages) > 0): ?>
                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($messages as $message): ?>

                                <tr class="<?= (int) $message["is_read"] === 0 ? 'unread-row' : '' ?>">

                                    <td>
                                        <?= (int) $message["id"] ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $message["name"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $message["email"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $message["subject"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $message["created_at"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>
                                    </td>

           <td>
    <?php if ((int) $message["is_read"] === 1): ?>
        <span class="read-status">Read</span>
    <?php else: ?>
        <span class="unread-status">Unread</span>
    <?php endif; ?>
</td>

                                   <td class="action-buttons">

    <a
        href="view_message.php?id=<?= (int) $message["id"] ?>"
        class="action-link"
    >
        View
    </a>

    <form
        action="delete_message.php"
        method="POST"
        onsubmit="return confirm('Are you sure you want to delete this message?');"
    >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $message["id"] ?>"
        >

      <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                $_SESSION["delete_token"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>"
        >

        <button type="submit" class="delete-button">
            Delete
        </button>

         </form>

           </td>

            </tr>

                 <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <?php if ($totalPages > 1): ?>

    <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="messages.php?<?= http_build_query([
                "search" => $search,
                "unread" => $showUnread ? "1" : null,
                "page" => $page - 1
            ]) ?>">
                Previous
            </a>
        <?php endif; ?>

        <span>
            Page <?= $page ?> of <?= $totalPages ?>
        </span>

        <?php if ($page < $totalPages): ?>
            <a href="messages.php?<?= http_build_query([
                "search" => $search,
                "unread" => $showUnread ? "1" : null,
                "page" => $page + 1
            ]) ?>">
                Next
            </a>
        <?php endif; ?>

    </div>

   <?php endif; ?>

            <?php else: ?>

                <p class="empty-message">
                    No contact messages have been received yet.
                </p>

            <?php endif; ?>

        </section>

    </main>

    <footer class="admin-footer">
        <p>&copy; <?= date("Y") ?> MyPortfolio Admin Panel</p>
    </footer>

</body>

</html>
