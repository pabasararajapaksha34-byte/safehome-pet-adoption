
<?php
session_start();
require_once "config/database.php";

// If user is already logged in, redirect to dashboard.
if (isset($_SESSION["user_id"])) {
    header("Location: user-dashboard.php");
    exit();
}

// Prevent browser from caching the login page.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT user_id, full_name, email, password
         FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];

            // Redirect to user dashboard after successful login.
            header("Location: user-dashboard.php");
            exit();

        } else {
            $message = "Incorrect email or password!";
        }

    } else {
        $message = "Incorrect email or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | Login</title>

<script>
    // Handle Safari Back-Forward Cache.
    window.addEventListener("pageshow", function (event) {

        if (event.persisted) {
            window.location.reload();
        }

    });
</script>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f4;
    min-height: 100vh;
}

/* Header */

.header {
    background-color: #075b3b;
    color: white;
    text-align: center;
    padding: 25px 15px;
}

.header h1 {
    font-size: 30px;
    margin-bottom: 8px;
}

.header p {
    font-size: 14px;
}

/* Back Button */

.back-btn {
    display: inline-block;
    margin: 20px;
    padding: 10px 20px;
    background-color: #075b3b;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
}

.back-btn:hover {
    background-color: #06452e;
}

/* Login Container */

.login-container {
    width: 90%;
    max-width: 420px;
    background-color: white;
    margin: 30px auto;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.login-container h2 {
    color: #075b3b;
    margin-bottom: 10px;
}

.login-container p {
    color: #666;
    font-size: 14px;
    margin-bottom: 25px;
}

/* Input Fields */

input {
    width: 100%;
    padding: 13px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    outline: none;
}

input:focus {
    border-color: #075b3b;
}

/* Login Button */

.login-btn {
    width: 100%;
    padding: 13px;
    background-color: #075b3b;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
}

.login-btn:hover {
    background-color: #06452e;
}

/* Error Message */

.error {
    color: #d93025;
    margin-top: 15px;
    font-size: 14px;
}

/* Footer */

.footer {
    background-color: #075b3b;
    color: white;
    text-align: center;
    padding: 18px;
    margin-top: 60px;
    font-size: 13px;
}

/* Responsive */

@media (max-width: 480px) {

    .login-container {
        padding: 25px 20px;
    }

    .header h1 {
        font-size: 25px;
    }

}

</style>

</head>

<body>

<!-- Header -->

<div class="header">

    <h1>🐾 SafeHome</h1>

    <p>Give Every Animal a Safe Home</p>

</div>

<!-- Back Button -->

<a href="../index.php" class="back-btn">
    ← Back
</a>

<!-- Login Form -->

<div class="login-container">

    <h2>Welcome Back!</h2>

    <p>Login to your SafeHome account</p>

    <form method="POST">

        <input
        type="email"
        name="email"
        placeholder="Email Address"
        required>

        <input
        type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

    <?php if (!empty($message)) { ?>

        <div class="error">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

</div>

<!-- Footer -->

<div class="footer">

    <p>© 2026 SafeHome | Protecting Every Paw</p>

</div>

</body>
</html>
