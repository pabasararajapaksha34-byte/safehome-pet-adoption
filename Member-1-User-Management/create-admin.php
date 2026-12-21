<?php
session_start();
require_once "config/database.php";

// Only logged-in admins can create new admins
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: admin-login.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    $csrfToken = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $csrfToken)) {
        $message = "Invalid request!";
    }
    elseif ($name === "" || strlen($name) > 100) {
        $message = "Please enter a valid name!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 100) {
        $message = "Please enter a valid email!";
    }
    elseif (!preg_match("/^[0-9+\-\s]{7,15}$/", $phone)) {
        $message = "Please enter a valid phone number!";
    }
    elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters!";
    }
    elseif ($password !== $confirm) {
        $message = "Passwords do not match!";
    }
    else {

        // Check whether email already exists
        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );

        if (!$check) {
            $message = "Something went wrong.";
        } else {

            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {

                $message = "Email already exists!";

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $role = "admin";

                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (full_name, email, phone, password, role)
                    VALUES (?, ?, ?, ?, ?)"
                );

                if ($stmt) {

                    $stmt->bind_param(
                        "sssss",
                        $name,
                        $email,
                        $phone,
                        $hashedPassword,
                        $role
                    );

                    if ($stmt->execute()) {

                        header("Location: create-admin.php?success=1");
                        exit();

                    } else {
                        $message = "Unable to create admin account.";
                    }

                    $stmt->close();

                } else {
                    $message = "Unable to create admin account.";
                }
            }

            $check->close();
        }
    }
}

if (isset($_GET["success"])) {
    $message = "New admin account created successfully!";
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin - SafeHome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Create New Admin Account</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <input type="hidden" name="csrf_token"
        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <input type="text" name="full_name"
        placeholder="Full Name" maxlength="100" required>

        <input type="email" name="email"
        placeholder="Email Address" maxlength="100" required>

        <input type="text" name="phone"
        placeholder="Phone Number" required>

        <input type="password" name="password"
        placeholder="Password (minimum 8 characters)" required>

        <input type="password" name="confirm_password"
        placeholder="Confirm Password" required>

        <button type="submit">Create Admin</button>

    </form>

    <br>

    <a href="admin-dashboard.php">Back to Dashboard</a>

</body>
</html>