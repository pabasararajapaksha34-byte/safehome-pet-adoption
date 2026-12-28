
<?php
session_start();

require_once "config/database.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Admin access check
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: admin-login.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$userId = (int) $_SESSION["user_id"];
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        die("Invalid request. Please refresh the page.");
    }

    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (
        $currentPassword === "" ||
        $newPassword === "" ||
        $confirmPassword === ""
    ) {
        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (strlen($newPassword) < 8) {
        $message = "New password must contain at least 8 characters.";
        $messageType = "error";

    } elseif ($newPassword !== $confirmPassword) {
        $message = "New password and confirm password do not match.";
        $messageType = "error";

    } elseif ($currentPassword === $newPassword) {
        $message = "New password must be different from current password.";
        $messageType = "error";

    } else {

        try {
            // Get current password hash
            $stmt = $conn->prepare(
                "SELECT password FROM users
                 WHERE user_id = ? AND role = 'admin'"
            );

            $stmt->bind_param("i", $userId);
            $stmt->execute();

            $admin = $stmt->get_result()->fetch_assoc();

            if (!$admin || !password_verify($currentPassword, $admin["password"])) {

                $message = "Current password is incorrect.";
                $messageType = "error";

            } else {

                // Hash new password
                $hashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                // Update password
                $update = $conn->prepare(
                    "UPDATE users
                     SET password = ?
                     WHERE user_id = ? AND role = 'admin'"
                );

                $update->bind_param(
                    "si",
                    $hashedPassword,
                    $userId
                );

                $update->execute();

                $message = "Password changed successfully!";
                $messageType = "success";

                // Rotate CSRF token
                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
            }

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());

            $message = "Unable to change password. Please try again.";
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | Change Admin Password</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f7f5;
    color: #333;
}

.container {
    max-width: 550px;
    margin: 60px auto;
    padding: 30px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    color: #198754;
    text-align: center;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 13px;
    background: #198754;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #146c43;
}

.message {
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 6px;
    text-align: center;
}

.success {
    background: #d1e7dd;
    color: #0f5132;
}

.error {
    background: #f8d7da;
    color: #842029;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #198754;
    text-decoration: none;
    font-weight: bold;
}
</style>

</head>

<body>

<div class="container">

    <h2>Change Password</h2>

    <?php if ($message !== ""): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
        >

        <div class="form-group">
            <label>Current Password</label>
            <input
                type="password"
                name="current_password"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input
                type="password"
                name="new_password"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input
                type="password"
                name="confirm_password"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit">Change Password</button>

    </form>

    <a href="admin-profile.php" class="back-link">
        Back to My Profile
    </a>

</div>

</body>
</html>
