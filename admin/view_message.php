
<?php

session_start();

// Protect the page
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../php/db.php";

// Get message ID from URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid message ID.");
}

// Retrieve the selected message
$stmt = $pdo->prepare(
    "SELECT id, name, email, subject, message, created_at
     FROM contact_messages
     WHERE id = :id
     LIMIT 1"
);

$stmt->execute([
    ":id" => $id
]);

$message = $stmt->fetch();

if (!$message) {
    http_response_code(404);
    exit("Message not found.");
}

// Automatically mark the message as Read when opened.
$updateStmt = $pdo->prepare(
    "UPDATE contact_messages
     SET is_read = 1
     WHERE id = :id"
);

$updateStmt->execute([
    ":id" => $id
]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Message Details | MyPortfolio</title>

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

        <section class="recent-section">

            <h1>Message Details</h1>

            <div class="message-details">

                <p>
                    <strong>Message ID:</strong>
                    <?= (int) $message["id"] ?>
                </p>

                <p>
                    <strong>Sender Name:</strong>
                    <?= htmlspecialchars(
                        $message["name"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars(
                        $message["email"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <p>
                    <strong>Subject:</strong>
                    <?= htmlspecialchars(
                        $message["subject"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <p>
                    <strong>Date Received:</strong>
                    <?= htmlspecialchars(
                        $message["created_at"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <div class="message-content">

                    <h3>Message Content</h3>

                    <p><?= nl2br(htmlspecialchars(
                        $message["message"],
                        ENT_QUOTES,
                        "UTF-8"
                    )) ?></p>

                </div>

            </div>

            <a href="messages.php" class="back-button">
                Back to Messages
            </a>

        </section>

    </main>

    <footer class="admin-footer">
        <p>&copy; <?= date("Y") ?> MyPortfolio Admin Panel</p>
    </footer>

</body>

</html>
