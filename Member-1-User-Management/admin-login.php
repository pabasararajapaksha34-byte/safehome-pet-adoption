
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f9f7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
        }

        /* Navigation */

        nav {
            background: #176b50;
            padding: 20px 8%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px #00000015;
        }

        nav h2 {
            font-size: 26px;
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
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 20px;
        }

        /* Login Card */

        .login-card {
            background: white;
            width: 100%;
            max-width: 430px;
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
            font-size: 55px;
            margin-bottom: 12px;
        }

        .logo h2 {
            color: #176b50;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .logo p {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Form */

        .form-group {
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
            width: 100%;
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
            background: #176b50;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: auto;
        }

        footer p {
            font-size: 14px;
        }

        /* Responsive */

        @media(max-width: 500px) {

            nav {
                padding: 18px 20px;
            }

            nav h2 {
                font-size: 22px;
            }

            .login-card {
                padding: 30px 22px;
            }

            .logo h2 {
                font-size: 24px;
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
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <!-- Login Form -->

        <form method="POST" action="">

            <input type="hidden"
                   name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <!-- Email -->

            <div class="form-group">

                <label for="email">Admin Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your admin email"
                    value="<?php echo htmlspecialchars($email ?? ""); ?>"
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
                Login as Admin →
            </button>

        </form>


        <!-- Back Button -->

        <div style="text-align:center;">

            <a href="javascript:history.back()" class="back-btn">
                ← Go Back
            </a>

        </div>

    </div>

</div>


<!-- Footer -->

<footer>

    <p>
        &copy; <?php echo date("Y"); ?>
        SafeHome | Protecting Every Paw 🐾
    </p>

</footer>

</body>
</html>
