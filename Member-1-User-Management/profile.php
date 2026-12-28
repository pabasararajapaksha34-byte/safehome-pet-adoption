
<?php
session_start();
require_once "config/database.php";

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Prevent browser from showing an outdated cached profile page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Get the latest user details from the database
$userId = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email, phone, address, city
     FROM users
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();

// Update session details
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | My Profile</title>

<script>
    // If the browser Back button is used, return to dashboard.
    history.pushState(null, "", location.href);

    window.addEventListener("popstate", function () {
        window.location.replace("user-dashboard.php");
    });
</script>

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

.profile-container {
    width: 90%;
    max-width: 500px;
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
    padding: 18px;
    border-radius: 7px;
    margin-top: 20px;
    text-align: left;
}

.user-info p {
    color: #444;
    font-size: 14px;
    margin: 13px 0;
    overflow-wrap: anywhere;
    line-height: 1.5;
}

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

.password-btn {
    background-color: #2874a6;
}

.password-btn:hover {
    background-color: #1b4f72;
}

.logout-btn {
    background-color: #c0392b;
}

.logout-btn:hover {
    background-color: #922b21;
}

.footer {
    background-color: #075b3b;
    color: white;
    text-align: center;
    padding: 18px;
    margin-top: 60px;
    font-size: 13px;
}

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

<div class="header">
    <h1>🐾 SafeHome</h1>
    <p>Give Every Animal a Safe Home</p>
</div>

<a href="user-dashboard.php" class="back-btn">← Back to Dashboard</a>

<div class="profile-container">

    <div class="profile-icon">👤</div>

    <h2>My Profile</h2>

    <p>
        Welcome,
        <strong>
            <?php echo htmlspecialchars($user["full_name"]); ?>
        </strong>!
    </p>

    <div class="user-info">

        <p>
            <strong>Full Name:</strong>
            <?php echo htmlspecialchars($user["full_name"]); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($user["email"]); ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?php echo htmlspecialchars($user["phone"]); ?>
        </p>

        <p>
            <strong>Address:</strong>
            <?php echo htmlspecialchars($user["address"] ?? "Not provided"); ?>
        </p>

        <p>
            <strong>City:</strong>
            <?php echo htmlspecialchars($user["city"] ?? "Not provided"); ?>
        </p>

    </div>

    <a href="edit-profile.php" class="btn edit-btn">
        Edit Profile
    </a>

    <a href="change-password.php" class="btn password-btn">
        Change Password
    </a>

    <a href="logout.php" class="btn logout-btn">
        Logout
    </a>

</div>

<div class="footer">
    <p>© 2026 SafeHome | Protecting Every Paw</p>
</div>

</body>
</html>
