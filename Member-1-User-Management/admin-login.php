
<?php
session_start();
require_once "config/database.php";

// Redirect already logged-in admins
if (
    isset($_SESSION["user_id"]) &&
    ($_SESSION["role"] ?? "") === "admin"
) {
    header("Location: admin-dashboard.php");
    exit();
}

$message = "";

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $csrfToken = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $csrfToken)) {

        $message = "Invalid request!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email!";

    } else {

        $stmt = $conn->prepare(
            "SELECT user_id, full_name, email, password, role
             FROM users
             WHERE email = ? AND role = 'admin'"
        );

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {

                $admin = $result->fetch_assoc();

                if (password_verify($password, $admin["password"])) {

                    session_regenerate_id(true);

                    $_SESSION["user_id"] = $admin["user_id"];
                    $_SESSION["full_name"] = $admin["full_name"];
                    $_SESSION["email"] = $admin["email"];
                    $_SESSION["role"] = "admin";

                    $_SESSION["csrf_token"] =
                        bin2hex(random_bytes(32));

                    header("Location: admin-dashboard.php");
                    exit();

                } else {

                    $message = "Invalid email or password!";

                }

            } else {

                $message = "Invalid email or password!";

            }

            $stmt->close();

        } else {

            $message = "Something went wrong. Please try again.";

        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login - SafeHome</title>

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
            background: #f5f9f7;
            display: flex;
            flex-direction: column;
            color: #333;
            overflow-x: hidden;
        }

        /* Navigation */

        nav {
            width: 100%;
            background: #176b50;
            padding: 20px 8%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 3px 12px #00000015;
        }

        nav h2 {
            font-size: clamp(21px, 3vw, 26px);
        }

        .nav-right a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-right a:hover {
            text-decoration: underline;
        }

        /* Main Section */

        .main {
            width: 100%;
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        /* Login Card */

        .login-card {
            background: white;
            width: 100%;
            max-width: 430px;
            min-width: 0;
            padding: 40px 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px #00000012;
            border: 1px solid #e5eee9;
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo .icon {
            font-size: clamp(42px, 6vw, 55px);
            margin-bottom: 12px;
        }

        .logo h2 {
            color: #176b50;
            font-size: clamp(23px, 3vw, 27px);
            margin-bottom: 10px;
        }

        .logo p {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            overflow-wrap: break-word;
        }

        /* Form */

        .form-group {
            min-width: 0;
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #333;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 14px;
            border: 1px solid #d5e3da;
            border-radius: 7px;
            outline: none;
            font-size: 15px;
            background: #fbfdfc;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #176b50;
            box-shadow: 0 0 0 3px #176b5015;
        }

        /* Login Button */

        .login-btn {
            width: 100%;
            padding: 15px;
            background: #176b50;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #10543e;
            transform: translateY(-2px);
        }

        /* Error Message */

        .error-message {
            background: #fdebea;
            color: #c0392b;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
            line-height: 1.6;
            overflow-wrap: break-word;
        }

        /* Back Button */

        .back-btn {
            display: inline-block;
            margin-top: 22px;
            text-decoration: none;
            color: #176b50;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-btn:hover {
            color: #10543e;
        }

        /* Footer */

        footer {
            width: 100%;
            background: #176b50;
            color: white;
            text-align: center;
            padding: 22px 15px;
            margin-top: auto;
        }

        footer p {
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: break-word;
        }

        /* Tablet */

        @media (max-width: 768px) {

            nav {
                padding: 20px 5%;
            }

            .main {
                padding: 35px 20px;
            }

            .login-card {
                max-width: 430px;
                padding: 35px 30px;
            }

        }

        /* Mobile */

        @media (max-width: 550px) {

            nav {
                padding: 18px 20px;
            }

            nav h2 {
                font-size: 22px;
            }

            .main {
                padding: 30px 15px;
            }

            .login-card {
                width: 100%;
                padding: 30px 22px;
                border-radius: 12px;
            }

            .logo h2 {
                font-size: 24px;
            }

            .form-group input {
                padding: 13px;
                font-size: 16px;
            }

            .login-btn {
                padding: 14px;
                font-size: 15px;
            }

        }

        /* Small Mobile */

        @media (max-width: 380px) {

            nav {
                padding: 16px 14px;
            }

            nav h2 {
                font-size: 20px;
            }

            .main {
                padding: 25px 12px;
            }

            .login-card {
                padding: 25px 18px;
            }

            .logo h2 {
                font-size: 22px;
            }

            .logo p {
                font-size: 13px;
            }

            .back-btn {
                font-size: 13px;
            }

            footer p {
                font-size: 12px;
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

<!-- Navigation -->

<nav>

    <h2>SafeHome 🐾</h2>

    <div class="nav-right">
        <a href="../index.php">Home</a>
    </div>

</nav>

<!-- Main Login Section -->

<div class="main">

    <div class="login-card">

        <!-- Logo -->

        <div class="logo">

            <div class="icon">🛡️</div>

            <h2>Admin Login</h2>

            <p>
                Welcome back! Please login to access
                your SafeHome admin dashboard.
            </p>

        </div>

        <!-- Error Message -->

        <?php if ($message !== ""): ?>

            <div class="error-message">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>

        <?php endif; ?>

        <!-- Login Form -->

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8'); ?>"
            >

            <!-- Email -->

            <div class="form-group">

                <label for="email">Admin Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your admin email"
                    value="<?= htmlspecialchars($email ?? "", ENT_QUOTES, 'UTF-8'); ?>"
                    autocomplete="username"
                    required
                >

            </div>

            <!-- Password -->

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

            </div>

            <!-- Login Button -->

            <button type="submit" class="login-btn">
                Login as Admin &rarr;
            </button>

        </form>

        <!-- Back Button -->

        <div style="text-align:center;">

            <a href="javascript:history.back()" class="back-btn">
                &larr; Go Back
            </a>

        </div>

    </div>

</div>

<!-- Footer -->

<footer>

    <p>
        &copy; <?= date("Y"); ?>
        SafeHome | Protecting Every Paw 🐾
    </p>

</footer>

</body>
</html>
