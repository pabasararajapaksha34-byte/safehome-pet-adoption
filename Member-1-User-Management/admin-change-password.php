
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
            $stmt->close();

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
                $update->close();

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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>SafeHome | Change Admin Password</title>

    <style>

        /* General Reset */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            width: 100%;
            scroll-behavior: smooth;
        }

        body {
            width: 100%;
            min-height: 100vh;
            background: #f4f7f5;
            color: #333;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Main Container */

        .container {
            width: 90%;
            max-width: 550px;
            min-width: 0;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        /* Heading */

        h2 {
            color: #198754;
            font-size: clamp(23px, 3vw, 28px);
            text-align: center;
            margin-bottom: 25px;
        }

        /* Form Fields */

        .form-group {
            min-width: 0;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
            background: white;
            transition: 0.3s;
        }

        input:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        /* Submit Button */

        button {
            display: block;
            width: 100%;
            padding: 14px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #146c43;
        }

        /* Messages */

        .message {
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }

        /* Back Link */

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #198754;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            line-height: 1.6;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #146c43;
            text-decoration: underline;
        }

        /* Tablet */

        @media (max-width: 768px) {

            .container {
                margin: 45px auto;
                padding: 30px;
            }

        }

        /* Mobile */

        @media (max-width: 550px) {

            .container {
                width: 92%;
                margin: 30px auto;
                padding: 27px 22px;
                border-radius: 10px;
            }

            h2 {
                font-size: 23px;
                margin-bottom: 23px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            input {
                font-size: 16px;
                padding: 12px;
            }

            button {
                padding: 13px;
                font-size: 15px;
            }

        }

        /* Small Mobile */

        @media (max-width: 380px) {

            .container {
                width: 94%;
                margin: 22px auto;
                padding: 23px 17px;
            }

            h2 {
                font-size: 21px;
            }

            label {
                font-size: 13px;
            }

            .back-link {
                font-size: 13px;
            }

        }

        /* Reduced Motion */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <h2>Change Password</h2>

    <?php if ($message !== ""): ?>

        <div class="message <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="form-group">

            <label for="current_password">Current Password</label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                autocomplete="current-password"
                required
            >

        </div>

        <div class="form-group">

            <label for="new_password">New Password</label>

            <input
                type="password"
                id="new_password"
                name="new_password"
                minlength="8"
                autocomplete="new-password"
                required
            >

        </div>

        <div class="form-group">

            <label for="confirm_password">Confirm New Password</label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                autocomplete="new-password"
                required
            >

        </div>

        <button type="submit">
            Change Password
        </button>

    </form>

    <a href="admin-profile.php" class="back-link">
        Back to My Profile
    </a>

</div>

</body>
</html>

<?php
$conn->close();
?>
