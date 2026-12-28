
<?php
require_once "config/database.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = trim($_POST["first_name"]);
    $lastName = trim($_POST["last_name"]);
    $name = $firstName . " " . $lastName;

    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];
    $address = trim($_POST["address"]);
    $city = trim($_POST["city"]);

    if ($password !== $confirm) {

        $message = "Passwords do not match!";

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users
            (full_name, email, phone, password, address, city)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $name,
            $email,
            $phone,
            $hashedPassword,
            $address,
            $city
        );

        if ($stmt->execute()) {
            $message = "Account created successfully!";
            $success = true;
        } else {
            $message = "Registration failed. Email may already exist.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | Registration</title>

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

/* Registration Container */

.register-container {
    width: 90%;
    max-width: 650px;
    background-color: white;
    margin: 20px auto 40px;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.register-container h2 {
    color: #075b3b;
    margin-bottom: 10px;
}

.register-container .description {
    color: #666;
    font-size: 14px;
    margin-bottom: 25px;
}

/* Form Layout */

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group {
    text-align: left;
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 15px;
    font-weight: bold;
    color: #333;
}

input,
textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    outline: none;
    font-family: Arial, sans-serif;
}

textarea {
    resize: vertical;
    min-height: 90px;
}

input:focus,
textarea:focus {
    border-color: #075b3b;
}

/* Required Fields */

.required-note {
    text-align: left;
    color: #666;
    font-size: 13px;
    margin: 5px 0 20px;
}

/* Create Account Button */

.register-btn {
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

.register-btn:hover {
    background-color: #06452e;
}

/* Messages */

.message {
    margin-top: 18px;
    font-size: 14px;
    color: #d93025;
}

.success {
    color: #075b3b;
}

/* Login Link */

.login-link {
    margin-top: 22px;
    font-size: 14px;
    color: #555;
}

.login-link a {
    color: #075b3b;
    font-weight: bold;
    text-decoration: none;
}

.login-link a:hover {
    text-decoration: underline;
}

/* Footer */

.footer {
    background-color: #075b3b;
    color: white;
    text-align: center;
    padding: 18px;
    margin-top: 40px;
    font-size: 13px;
}

/* Responsive */

@media (max-width: 480px) {

    .register-container {
        padding: 25px 20px;
    }

    .header h1 {
        font-size: 25px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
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

<a href="index.php" class="back-btn">
    ← Back
</a>

<!-- Registration Form -->

<div class="register-container">

    <h2>SafeHome Account</h2>

    <p class="description">
        Create your SafeHome account and join our community.
    </p>

    <form method="POST">

        <div class="form-row">

            <div class="form-group">
                <label>First Name *</label>
                <input
                    type="text"
                    name="first_name"
                    placeholder="First name"
                    required>
            </div>

            <div class="form-group">
                <label>Last Name *</label>
                <input
                    type="text"
                    name="last_name"
                    placeholder="Last name"
                    required>
            </div>

        </div>

        <div class="form-group">
            <label>Email Address *</label>
            <input
                type="email"
                name="email"
                placeholder="example@gmail.com"
                required>
        </div>

        <div class="form-group">
            <label>Phone Number *</label>
            <input
                type="tel"
                name="phone"
                placeholder="07XXXXXXXX"
                required>
        </div>

        <div class="form-group">
            <label>Password *</label>
            <input
                type="password"
                name="password"
                placeholder="Create password"
                required>
        </div>

        <div class="form-group">
            <label>Confirm Password *</label>
            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm password"
                required>
        </div>

        <div class="form-group">
            <label>Address *</label>
            <textarea
                name="address"
                placeholder="Enter your address"
                required></textarea>
        </div>

        <div class="form-group">
            <label>City *</label>
            <input
                type="text"
                name="city"
                placeholder="Enter your city"
                required>
        </div>

        <p class="required-note">
            * Required fields
        </p>

        <button type="submit" class="register-btn">
            Create Account
        </button>

    </form>

    <?php if (!empty($message)) { ?>

        <p class="message <?php echo $success ? 'success' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <div class="login-link">

        Already have an account?

        <a href="login.php">Login Here</a>

    </div>

</div>

<!-- Footer -->

<div class="footer">

    <p>© 2026 SafeHome | Protecting Every Paw</p>

</div>

</body>
</html>