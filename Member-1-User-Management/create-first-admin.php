
<?php

// Enable error reporting during development
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();

require_once "config/database.php";

$message = "";
$messageType = "";

// CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF validation
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {

        $message = "Invalid request. Please try again.";
        $messageType = "error";

    } else {

        $firstName = trim($_POST["first_name"] ?? "");
        $lastName = trim($_POST["last_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirmPassword = $_POST["confirm_password"] ?? "";
        $address = trim($_POST["address"] ?? "");
        $city = trim($_POST["city"] ?? "");

        $fullName = $firstName . " " . $lastName;

        try {

            // Check whether an admin already exists
            $check = $conn->query(
                "SELECT user_id FROM users
                 WHERE role = 'admin'
                 LIMIT 1"
            );

            if ($check->num_rows > 0) {

                $message = "An admin account already exists!";
                $messageType = "error";

            } elseif (
                $firstName === "" ||
                $lastName === "" ||
                $email === "" ||
                $phone === "" ||
                $password === "" ||
                $confirmPassword === "" ||
                $address === "" ||
                $city === ""
            ) {

                $message = "Please fill in all fields.";
                $messageType = "error";

            } elseif (
                strlen($firstName) > 100 ||
                strlen($lastName) > 100 ||
                strlen($fullName) > 100 ||
                strlen($email) > 100 ||
                strlen($phone) > 20 ||
                strlen($city) > 100
            ) {

                $message = "One or more fields are too long.";
                $messageType = "error";

            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                $message = "Please enter a valid email address.";
                $messageType = "error";

            } elseif (strlen($password) < 8) {

                $message = "Password must contain at least 8 characters.";
                $messageType = "error";

            } elseif ($password !== $confirmPassword) {

                $message = "Passwords do not match!";
                $messageType = "error";

            } else {

                // Hash password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $role = "admin";

                // Insert first admin
                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (full_name, email, phone, password, address, city, role)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "sssssss",
                    $fullName,
                    $email,
                    $phone,
                    $hashedPassword,
                    $address,
                    $city,
                    $role
                );

                $stmt->execute();

                $stmt->close();

                $message = "First admin account created successfully!";
                $messageType = "success";

                // Clear form after successful registration
                $_POST = [];
            }

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {

                $message = "This email address is already registered.";

            } else {

                error_log("SafeHome Admin Registration Error: " . $e->getMessage());

                $message = "Database error. Please check your database configuration and table columns.";

            }

            $messageType = "error";
        }
    }
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create First Admin - SafeHome</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

html {
    width: 100%;
    min-height: 100%;
    overflow-x: hidden;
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

    padding: 20px clamp(20px, 8%, 100px);

    color: white;

    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 15px;
    flex-wrap: wrap;

    box-shadow: 0 3px 12px #00000015;
}

nav h2 {
    font-size: clamp(21px, 3vw, 26px);
}

nav span {
    font-size: 14px;
}

/* Main section */

.main {
    width: 100%;
    flex: 1;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 40px 20px;
}

/* Form card */

.form-card {
    background: white;

    width: 100%;
    max-width: 480px;
    min-width: 0;

    padding: clamp(22px, 5vw, 40px);

    border-radius: 14px;

    box-shadow: 0 5px 25px #00000012;

    border: 1px solid #e5eee9;
}

.form-header {
    text-align: center;
    margin-bottom: 30px;
}

.form-header .icon {
    font-size: clamp(42px, 8vw, 55px);
    margin-bottom: 12px;
}

.form-header h1 {
    color: #176b50;

    font-size: clamp(21px, 4vw, 26px);

    margin-bottom: 12px;

    overflow-wrap: anywhere;
}

.form-header p {
    color: #777;

    font-size: 14px;
    line-height: 1.6;

    overflow-wrap: anywhere;
}

/* Form fields */

.form-group {
    width: 100%;
    min-width: 0;

    margin-bottom: 20px;
}

.form-group label {
    display: block;

    margin-bottom: 9px;

    font-size: 14px;
    font-weight: bold;

    color: #333;

    overflow-wrap: anywhere;
}

.form-group input,
.form-group textarea {
    display: block;

    width: 100%;
    max-width: 100%;
    min-width: 0;

    padding: 14px;

    border: 1px solid #d5e3da;
    border-radius: 7px;

    outline: none;

    font-size: 15px;

    background: #fbfdfc;

    transition: 0.3s;
}

.form-group textarea {
    min-height: 85px;
    resize: vertical;
    line-height: 1.5;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #176b50;
    box-shadow: 0 0 0 3px #176b5015;
}

/* Messages */

.message {
    padding: 14px;

    border-radius: 7px;

    margin-bottom: 22px;

    font-size: 14px;
    text-align: center;
    line-height: 1.5;

    overflow-wrap: anywhere;
}

.success {
    background: #e3f3eb;
    color: #176b50;
}

.error {
    background: #fdebea;
    color: #c0392b;
}

/* Create button */

.create-btn {
    width: 100%;
    min-height: 48px;

    padding: 15px;

    background: #176b50;
    color: white;

    border: none;
    border-radius: 7px;

    font-size: 16px;
    font-weight: bold;

    cursor: pointer;
    transition: 0.3s;

    overflow-wrap: anywhere;
}

.create-btn:hover {
    background: #10543e;
    transform: translateY(-2px);
}

/* Back button */

.back-btn {
    display: block;

    text-align: center;

    margin-top: 23px;

    color: #176b50;
    text-decoration: none;

    font-size: 14px;
    font-weight: bold;

    overflow-wrap: anywhere;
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
    line-height: 1.5;

    overflow-wrap: anywhere;
}

/* Tablet */

@media (max-width: 768px) {

    nav {
        padding: 18px 25px;
    }

    .main {
        padding: 35px 20px;
        align-items: flex-start;
    }

    .form-card {
        max-width: 480px;
    }

}

/* Mobile */

@media (max-width: 550px) {

    nav {
        padding: 17px 20px;

        justify-content: center;
        text-align: center;

        gap: 8px;
    }

    nav h2 {
        font-size: 22px;
    }

    nav span {
        width: 100%;
        font-size: 13px;
    }

    .main {
        padding: 25px 15px;
    }

    .form-card {
        padding: 28px 22px;
        border-radius: 12px;
    }

    .form-header {
        margin-bottom: 25px;
    }

    .form-header h1 {
        font-size: 23px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group input,
    .form-group textarea {
        font-size: 16px;
    }

    footer {
        padding: 18px 12px;
    }

}

/* Small mobile */

@media (max-width: 380px) {

    nav {
        padding: 15px 12px;
    }

    nav h2 {
        font-size: 20px;
    }

    .main {
        padding: 20px 10px;
    }

    .form-card {
        padding: 24px 16px;
    }

    .form-header h1 {
        font-size: 21px;
    }

    .form-header p {
        font-size: 13px;
    }

    .form-group label {
        font-size: 13px;
    }

    .create-btn {
        font-size: 15px;
        padding: 13px 8px;
    }

    footer p {
        font-size: 12px;
    }

}

/* Accessibility */

@media (prefers-reduced-motion: reduce) {

    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
    }

}

</style>

</head>

<body>

<nav>

    <h2>SafeHome 🐾</h2>

    <span>Initial Admin Setup</span>

</nav>

<div class="main">

    <div class="form-card">

        <div class="form-header">

            <div class="icon">🛡️</div>

            <h1>Create First Admin</h1>

            <p>
                Set up your first SafeHome administrator
                account to manage the system.
            </p>

        </div>

        <?php if ($message !== ""): ?>

            <div class="message <?php echo htmlspecialchars($messageType); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
            >

            <div class="form-group">

                <label for="first_name">First Name</label>

                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    placeholder="Enter your first name"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($_POST["first_name"] ?? ""); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="last_name">Last Name</label>

                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    placeholder="Enter your last name"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($_POST["last_name"] ?? ""); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter phone number"
                    maxlength="20"
                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="address">Address</label>

                <textarea
                    id="address"
                    name="address"
                    placeholder="Enter your address"
                    required
                ><?php echo htmlspecialchars($_POST["address"] ?? ""); ?></textarea>

            </div>

            <div class="form-group">

                <label for="city">City</label>

                <input
                    type="text"
                    id="city"
                    name="city"
                    placeholder="Enter your city"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($_POST["city"] ?? ""); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimum 8 characters"
                    minlength="8"
                    required
                >

            </div>

            <div class="form-group">

                <label for="confirm_password">Confirm Password</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Re-enter your password"
                    minlength="8"
                    required
                >

            </div>

            <button type="submit" class="create-btn">
                + Create First Admin
            </button>

        </form>

        <a href="../index.php" class="back-btn">
            ← Back to Home
        </a>

    </div>

</div>

<footer>

    <p>
        &copy; <?php echo date("Y"); ?>
        SafeHome | Protecting Every Paw 🐾
    </p>

</footer>

</body>
</html>
