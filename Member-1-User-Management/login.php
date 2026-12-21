<?php
session_start();
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT user_id, full_name, email, password
         FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];

            header("Location: profile.php");
            exit();

        } else {
            $message = "Incorrect email or password!";
        }

    } else {
        $message = "Incorrect email or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SafeHome | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="register-box">

    <h1>🐾 SafeHome</h1>
    <p>Welcome Back!</p>

    <form method="POST">

        <input type="email"
        name="email"
        placeholder="Email Address"
        required>

        <input type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit">Login</button>

    </form>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

</div>

</body>
</html>