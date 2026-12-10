
<?php

session_start();

// Redirect administrators who are already logged in
if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit;
}

require_once __DIR__ . "/../php/db.php";

$error = "";

// Create CSRF token
if (empty($_SESSION["login_token"])) {
    $_SESSION["login_token"] = bin2hex(random_bytes(32));
}

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["login_token"], $token)) {

        $error = "Invalid request. Please refresh the page.";

    } elseif ($username === "" || $password === "") {

        $error = "Please enter your username and password.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, username, password
             FROM admins
             WHERE username = :username
             LIMIT 1"
        );

        $stmt->execute([
            ":username" => $username
        ]);

        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin["password"])) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            unset($_SESSION["login_token"]);

            header("Location: dashboard.php");
            exit;

        } else {

            $error = "Incorrect username or password.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | MyPortfolio</title>

    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <div class="login-container">

        <h1>Admin Login</h1>

        <p>Sign in to manage your portfolio.</p>

        <?php if ($error !== ""): ?>

            <div class="error-message">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["login_token"], ENT_QUOTES, "UTF-8") ?>"
            >

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                maxlength="50"
                required
            >

            <label for="password">Password</label>

           <div class="password-wrapper">
    <input
        type="password"
        name="password"
        id="password"
        required
    >

    <button type="button" id="togglePassword" class="password-toggle">
        <span id="eyeIcon">👁</span>
    </button>
</div>

            <button type="submit">
                Login
            </button>

        </form>

        <a href="../index.html" class="back-link">
            Back to Portfolio
        </a>

    </div>
    <script>
const passwordInput = document.getElementById("password");
const toggleButton = document.getElementById("togglePassword");
const eyeIcon = document.getElementById("eyeIcon");

toggleButton.addEventListener("click", function () {
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.textContent = "🙈";
    } else {
        passwordInput.type = "password";
        eyeIcon.textContent = "👁";
    }
});
</script>

</body>

</html>
