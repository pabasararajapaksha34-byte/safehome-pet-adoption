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
    <title>SafeHome | My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="register-box">
    <h1>🐾 SafeHome</h1>
    <h2>My Profile</h2>

    <p>Welcome,
        <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
    </p>

    <p>Email:
        <?php echo htmlspecialchars($_SESSION["email"]); ?>
    </p>
    <br>
<a href="edit-profile.php">Edit Profile</a>

<br><br>

<a href="logout.php">Logout</a>

    <p>You have successfully logged in!</p>
</div>

</body>
</html>