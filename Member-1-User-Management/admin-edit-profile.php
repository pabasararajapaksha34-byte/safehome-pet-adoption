
<?php
session_start();

require_once "config/database.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Admin access check
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: admin-login.php");
    exit();
}

// CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$userId = (int) $_SESSION["user_id"];
$message = "";
$messageType = "";

// Get current admin details
$stmt = $conn->prepare(
    "SELECT full_name, email, phone, address, city
     FROM users
     WHERE user_id = ? AND role = 'admin'"
);
$stmt->bind_param("i", $userId);
$stmt->execute();

$admin = $stmt->get_result()->fetch_assoc();

if (!$admin) {
    session_destroy();
    header("Location: admin-login.php");
    exit();
}

// Split full name
$nameParts = explode(" ", trim($admin["full_name"]), 2);

$firstName = $nameParts[0] ?? "";
$lastName = $nameParts[1] ?? "";

$email = $admin["email"];
$phone = $admin["phone"];
$address = $admin["address"] ?? "";
$city = $admin["city"] ?? "";

// Update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        die("Invalid request. Please refresh the page.");
    }

    $firstName = trim($_POST["first_name"] ?? "");
    $lastName = trim($_POST["last_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");

    if (
        $firstName === "" ||
        $lastName === "" ||
        $email === "" ||
        $phone === "" ||
        $address === "" ||
        $city === ""
    ) {
        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (
        strlen($firstName) > 50 ||
        strlen($lastName) > 50 ||
        strlen($email) > 100 ||
        strlen($phone) > 15 ||
        strlen($city) > 100
    ) {
        $message = "One or more fields exceed the allowed length.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        $fullName = $firstName . " " . $lastName;

        try {
            // Check whether another account uses this email
            $check = $conn->prepare(
                "SELECT user_id FROM users
                 WHERE email = ? AND user_id != ?"
            );
            $check->bind_param("si", $email, $userId);
            $check->execute();

            if ($check->get_result()->num_rows > 0) {
                $message = "This email address is already in use.";
                $messageType = "error";

            } else {

                $update = $conn->prepare(
                    "UPDATE users
                     SET full_name = ?, email = ?, phone = ?,
                         address = ?, city = ?
                     WHERE user_id = ? AND role = 'admin'"
                );

                $update->bind_param(
                    "sssssi",
                    $fullName,
                    $email,
                    $phone,
                    $address,
                    $city,
                    $userId
                );

                $update->execute();

                // Update session details
                $_SESSION["full_name"] = $fullName;
                $_SESSION["email"] = $email;

                $firstName = $firstName;
                $lastName = $lastName;

                $message = "Profile updated successfully!";
                $messageType = "success";
            }

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());

            $message = "Unable to update profile. Please try again.";
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | Edit Admin Profile</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f7f5;
    color: #333;
}

.container {
    max-width: 650px;
    margin: 50px auto;
    padding: 30px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    color: #198754;
    margin-bottom: 25px;
    text-align: center;
}

.form-group {
    margin-bottom: 17px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

textarea {
    resize: vertical;
    min-height: 80px;
}

button {
    width: 100%;
    padding: 13px;
    background: #198754;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #146c43;
}

.message {
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 6px;
    text-align: center;
}

.success {
    background: #d1e7dd;
    color: #0f5132;
}

.error {
    background: #f8d7da;
    color: #842029;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #198754;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="container">

    <h2>Edit Admin Profile</h2>

    <?php if ($message !== ""): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
        >

        <div class="form-group">
            <label>First Name</label>
            <input
                type="text"
                name="first_name"
                value="<?= htmlspecialchars($firstName) ?>"
                maxlength="50"
                required
            >
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input
                type="text"
                name="last_name"
                value="<?= htmlspecialchars($lastName) ?>"
                maxlength="50"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($email) ?>"
                maxlength="100"
                required
            >
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input
                type="text"
                name="phone"
                value="<?= htmlspecialchars($phone) ?>"
                maxlength="15"
                required
            >
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" required><?= htmlspecialchars($address) ?></textarea>
        </div>

        <div class="form-group">
            <label>City</label>
            <input
                type="text"
                name="city"
                value="<?= htmlspecialchars($city) ?>"
                maxlength="100"
                required
            >
        </div>

        <button type="submit">Update Profile</button>

    </form>

    <a href="admin-profile.php" class="back-link">
        Back to My Profile
    </a>

</div>

</body>
</html>
