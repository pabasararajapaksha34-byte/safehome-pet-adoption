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
<html>
<head>
    <title>Admin Login - SafeHome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>SafeHome Admin Login</h2>

    <form method="POST">

        <input type="hidden" name="csrf_token"
        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <input type="email" name="email"
        placeholder="Admin Email" required>

        <input type="password" name="password"
        placeholder="Password" required>

        <button type="submit">Login as Admin</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

</body>
</html>