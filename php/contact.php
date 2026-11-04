<?php

header("Content-Type: application/json; charset=UTF-8");

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit;
}

// Receive form information
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

// Check required fields
if (
    $name === "" ||
    $email === "" ||
    $subject === "" ||
    $message === ""
) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "All fields are required."
    ]);

    exit;
}

// Check maximum lengths
if (
    strlen($name) > 100 ||
    strlen($email) > 254 ||
    strlen($subject) > 150 ||
    strlen($message) > 5000
) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "One or more fields exceed the allowed length."
    ]);

    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);

    exit;
}

// Connect to database
require_once __DIR__ . "/db.php";

// Save message
try {

    $sql = "INSERT INTO contact_messages
            (name, email, subject, message)
            VALUES
            (:name, :email, :subject, :message)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":subject" => $subject,
        ":message" => $message
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Thank you! Your message has been saved successfully."
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save your message. Please try again later."
    ]);
}

exit;
?>
db.php