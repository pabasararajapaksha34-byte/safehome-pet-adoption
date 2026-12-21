<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Prevent creating another first admin
    $check = $conn->query(
        "SELECT user_id FROM users WHERE role = 'admin' LIMIT 1"
    );

    if ($check && $check->num_rows > 0) {
        $message = "An admin account already exists!";
    } else {

        $name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";

        if (
            $name === "" ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 8
        ) {
            $message = "Please enter valid details. Password needs 8 characters.";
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

            $stmt->bind_param(
                "sssss",
                $name,
                $email,
                $phone,
                $hashedPassword,
                $role
            );

            if ($stmt->execute()) {
                $message = "First admin account created successfully!";
            } else {
                $message = "Unable to create admin account.";
            }

            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create First Admin</title>
</head>
<body>

<h2>Create First SafeHome Admin</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">
    <input type="text" name="full_name"
           placeholder="Full Name" required>

    <input type="email" name="email"
           placeholder="Email" required>

    <input type="text" name="phone"
           placeholder="Phone Number" required>

    <input type="password" name="password"
           placeholder="Password (minimum 8 characters)" required>

    <button type="submit">Create First Admin</button>
</form>

</body>
</html>