<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeHome - User Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h2>SafeHome 🐾</h2>
    <nav>
        <a href="../index.php">Main Home</a>
        <a href="index.php">User Management</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<section class="welcome">
    <h1>User Management</h1>
    <p>Welcome to SafeHome User Management System.</p>
    <p>Manage your account and become a part of protecting animals.</p>

    <div class="buttons">
        <a href="login.php">Login</a>
        <a href="register.php">Create Account</a>
    </div>
</section>

<section class="features">
    <h2>User Services</h2>

    <div class="cards">
        <div class="card">
            <h3>Login</h3>
            <p>Access your SafeHome account.</p>
            <a href="login.php">Login Now</a>
        </div>

        <div class="card">
            <h3>Register</h3>
            <p>Create a new SafeHome account.</p>
            <a href="register.php">Register Now</a>
        </div>

        <div class="card">
            <h3>My Profile</h3>
            <p>View and update your account details.</p>
            <a href="profile.php">View Profile</a>
        </div>
    </div>
</section>

<footer>
    <p>©️ 2026 SafeHome | User Management Module</p>
</footer>

</body>
</html>