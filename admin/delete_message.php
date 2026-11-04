<?php

session_start();

// Only logged-in administrators can delete messages.
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Only accept POST requests.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Validate the security token.
$token = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["delete_token"]) ||
    !hash_equals($_SESSION["delete_token"], $token)
) {
    http_response_code(403);
    exit("Invalid security token. Please refresh the Messages page.");
}

// Validate message ID.
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid message ID.");
}

// Connect to database.
require_once __DIR__ . "/../php/db.php";

// Delete selected message.
$stmt = $pdo->prepare(
    "DELETE FROM contact_messages WHERE id = :id"
);

$stmt->execute([
    ":id" => $id
]);

// Redirect back to messages.
header("Location: messages.php?deleted=1");
exit;

?>