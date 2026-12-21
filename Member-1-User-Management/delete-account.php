<?php
session_start();
require_once "config/database.php";
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"];
    $user_id = $_SESSION["user_id"];
    $stmt = $conn->prepare(
        "SELECT password FROM users WHERE id = ?"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    if ($user && password_verify($password, $user["password"])) {
        $delete = $conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );
        $delete->bind_param("i", $user_id);
        if ($delete->execute()) {
            $delete->close();
            session_unset();
            session_destroy();
            header("Location: login.php?deleted=success");
            exit();
        } else {
            $message = "Account deletion failed!";
        }
        $delete->close();
    } else {
        $message = "Incorrect password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Account | SafeHome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="register-box">
    <h1>🐾 SafeHome</h1>
    <h2>Delete Account</h2>
    <p>Are you sure you want to permanently delete your account?</p>
    <form method="POST">
        <input type="password"
        name="password"
        placeholder="Enter your password"
        required>
        <button type="submit"
        onclick="return confirm('Are you sure? This action cannot be undone.')">
            Confirm Delete
        </button>
    </form>
    <p><?php echo htmlspecialchars($message); ?></p>
    <a href="profile.php">Cancel</a>
</div>
</body>
</html>