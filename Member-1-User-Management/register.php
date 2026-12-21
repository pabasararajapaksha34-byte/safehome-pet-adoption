<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, phone, password)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $name,
            $email,
            $phone,
            $hashedPassword
        );

        if ($stmt->execute()) {
            $message = "Account created successfully!";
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
    <title>SafeHome Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="register-box">

    <h1>🐾 SafeHome</h1>
    <p>Create your account</p>

    <form method="POST">

        <input type="text" name="name"
        placeholder="Full Name" required>

        <input type="email" name="email"
        placeholder="Email Address" required>

        <input type="text" name="phone"
        placeholder="Phone Number" required>

        <input type="password" name="password"
        placeholder="Password" required>

        <input type="password" name="confirm_password"
        placeholder="Confirm Password" required>

        <button type="submit">Create Account</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</div>

</body>
</html>