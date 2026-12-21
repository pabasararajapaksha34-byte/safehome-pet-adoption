<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | My Profile</title>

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

/* Profile Card */

.profile-container {
    width: 90%;
    max-width: 450px;
    background-color: white;
    margin: 30px auto;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.profile-container h2 {
    color: #075b3b;
    margin-bottom: 20px;
}

.profile-icon {
    font-size: 55px;
    margin-bottom: 15px;
}

.user-info {
    background-color: #f4f6f4;
    padding: 15px;
    border-radius: 7px;
    margin-bottom: 15px;
    text-align: left;
}

.user-info p {
    color: #444;
    font-size: 14px;
    margin: 8px 0;
    overflow-wrap: anywhere;
}

/* Buttons */

.btn {
    display: block;
    width: 100%;
    padding: 13px;
    margin-top: 15px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    font-size: 15px;
    font-weight: bold;
}

.edit-btn {
    background-color: #075b3b;
}

.edit-btn:hover {
    background-color: #06452e;
}

.logout-btn {
    background-color: #c0392b;
}

.logout-btn:hover {
    background-color: #922b21;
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

    .profile-container {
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

<a href="index.php" class="back-btn">
    ← Back
</a>

<!-- Profile Section -->

<div class="profile-container">

    <div class="profile-icon">👤</div>

    <h2>My Profile</h2>

    <p>
        Welcome,
        <strong>
            <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
        </strong>!
    </p>

    <br>

    <div class="user-info">

        <p>
            <strong>Full Name:</strong>
            <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($_SESSION["email"]); ?>
        </p>

    </div>

    <a href="edit-profile.php" class="btn edit-btn">
        Edit Profile
    </a>

    <a href="logout.php" class="btn logout-btn">
        Logout
    </a>

    <br>

    <p>You have successfully logged in!</p>

</div>

<!-- Footer -->

<div class="footer">

    <p>©️ 2026 SafeHome | Protecting Every Paw</p>

</div>

</body>
</html>