
<?php

session_start();

// Protect the page
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../php/db.php";

// Search contact messages
$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $stmt = $pdo->prepare(
        "SELECT id, name, email, subject, created_at
         FROM contact_messages
         WHERE name LIKE :name
            OR email LIKE :email
            OR subject LIKE :subject
         ORDER BY created_at DESC"
    );

    $searchTerm = "%" . $search . "%";

    $stmt->execute([
        ":name" => $searchTerm,
        ":email" => $searchTerm,
        ":subject" => $searchTerm
    ]);

} else {

    $stmt = $pdo->query(
        "SELECT id, name, email, subject, created_at
         FROM contact_messages
         ORDER BY created_at DESC"
    );

}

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

                <h2>All Messages</h2>

                <span>
                    Total: <?= count($messages) ?> messages
                </span>

            </div>
            <form method="GET" action="messages.php" class="search-form">

    <input
        type="search"
        name="search"
        placeholder="Search by name, email, or subject..."
        value="<?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?>"
    >

    <button type="submit">Search</button>

    <a href="messages.php" class="clear-search">Clear</a>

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
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($messages as $message): ?>

                                <tr>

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
