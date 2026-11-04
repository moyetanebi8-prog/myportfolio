<?php

session_start();

// Protect this page: only logged-in administrators can access it.
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../php/db.php";

// Count all contact messages.
$stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages");
$totalMessages = (int) $stmt->fetchColumn();

// Count messages received today.
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM contact_messages
     WHERE DATE(created_at) = CURDATE()"
);
$todayMessages = (int) $stmt->fetchColumn();

// Get the date of the latest message.
$stmt = $pdo->query(
    "SELECT created_at FROM contact_messages
     ORDER BY created_at DESC
     LIMIT 1"
);

$latestMessage = $stmt->fetchColumn();

// Get the five most recent messages.
$stmt = $pdo->query(
    "SELECT id, name, email, subject, created_at
     FROM contact_messages
     ORDER BY created_at DESC
     LIMIT 5"
);

$recentMessages = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | MyPortfolio</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <header class="admin-header">
        <a href="dashboard.php" class="admin-logo">MyPortfolio Admin</a>

        <nav class="admin-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="messages.php">Messages</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="admin-main">

        <section class="welcome-section">
            <h1>Welcome, <?= htmlspecialchars(
                $_SESSION["admin_username"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>!</h1>

            <p>Manage your portfolio messages from here.</p>
        </section>

        <section class="stats-grid">

    <div class="stat-card">
        <h2>Total Messages</h2>
        <p class="stat-number">
            <?= $totalMessages ?>
        </p>
    </div>

    <div class="stat-card">
        <h2>Today's Messages</h2>
        <p class="stat-number">
            <?= $todayMessages ?>
        </p>
    </div>

    <div class="stat-card">
        <h2>Latest Message</h2>
        <p class="stat-number stat-date">
            <?= $latestMessage
                ? htmlspecialchars($latestMessage, ENT_QUOTES, "UTF-8")
                : "No messages" ?>
        </p>
    </div>

</section>

        <section class="recent-section">

            <div class="section-heading">
                <h2>Recent Messages</h2>

                <a href="messages.php" class="view-all-link">
                    View All Messages
                </a>
            </div>

            <?php if (count($recentMessages) > 0): ?>

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($recentMessages as $message): ?>

                                <tr>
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
                                </tr>

                            <?php endforeach; ?>

                        </tbody>
                    </table>

                </div>

            <?php else: ?>

                <p class="empty-message">
                    No messages have been received yet.
                </p>

            <?php endif; ?>

        </section>

    </main>

    <footer class="admin-footer">
        <p>&copy; <?= date("Y") ?> MyPortfolio Admin Panel</p>
    </footer>

</body>

</html>