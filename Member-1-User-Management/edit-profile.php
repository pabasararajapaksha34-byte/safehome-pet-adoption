<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email, phone FROM users WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);

    if ($name === "" || $phone === "") {
        $message = "Please fill in all fields.";
    } else {

        $stmt = $conn->prepare(
            "UPDATE users SET full_name = ?, phone = ?
             WHERE user_id = ?"
        );

        $stmt->bind_param("ssi", $name, $phone, $user_id);

        if ($stmt->execute()) {
            $_SESSION["full_name"] = $name;
            $message = "Profile updated successfully!";
            $user["full_name"] = $name;
            $user["phone"] = $phone;
        } else {
            $message = "Profile update failed!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SafeHome | Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="register-box">

    <h1>🐾 SafeHome</h1>
    <h2>Edit My Profile</h2>

    <form method="POST">

        <input type="text"
        name="name"
        value="<?php echo htmlspecialchars($user['full_name']); ?>"
        placeholder="Full Name" required>

        <input type="email"
        value="<?php echo htmlspecialchars($user['email']); ?>"
        disabled>

        <input type="text"
        name="phone"
        value="<?php echo htmlspecialchars($user['phone']); ?>"
        placeholder="Phone Number" required>

        <button type="submit">Update Profile</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="profile.php">Back to Profile</a>

</div>

</body>
</html>