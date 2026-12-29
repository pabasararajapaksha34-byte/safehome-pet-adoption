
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
$stmt->close();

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
                $update->close();

                // Update session details
                $_SESSION["full_name"] = $fullName;
                $_SESSION["email"] = $email;

                $message = "Profile updated successfully!";
                $messageType = "success";
            }

            $check->close();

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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>SafeHome | Edit Admin Profile</title>

    <style>

        /* General Reset */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            width: 100%;
            scroll-behavior: smooth;
        }

        body {
            width: 100%;
            min-height: 100vh;
            background: #f4f7f5;
            color: #333;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Main Container */

        .container {
            width: 90%;
            max-width: 650px;
            min-width: 0;
            margin: 50px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        /* Heading */

        h2 {
            color: #198754;
            font-size: clamp(23px, 3vw, 28px);
            margin-bottom: 25px;
            text-align: center;
        }

        /* Form Fields */

        .form-group {
            min-width: 0;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input,
        textarea {
            display: block;
            width: 100%;
            min-width: 0;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            background: #fff;
            outline: none;
            transition: 0.3s;
        }

        input:focus,
        textarea:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
            line-height: 1.5;
        }

        /* Submit Button */

        button {
            display: block;
            width: 100%;
            padding: 14px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #146c43;
        }

        /* Messages */

        .message {
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }

        /* Back Link */

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #198754;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            line-height: 1.6;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #146c43;
            text-decoration: underline;
        }

        /* Tablet */

        @media (max-width: 768px) {

            .container {
                margin: 40px auto;
                padding: 30px;
            }

        }

        /* Mobile */

        @media (max-width: 550px) {

            .container {
                width: 92%;
                margin: 30px auto;
                padding: 25px 20px;
                border-radius: 10px;
            }

            h2 {
                font-size: 23px;
                margin-bottom: 22px;
            }

            .form-group {
                margin-bottom: 17px;
            }

            input,
            textarea {
                font-size: 16px;
                padding: 12px;
            }

            button {
                padding: 13px;
                font-size: 15px;
            }

        }

        /* Small Mobile */

        @media (max-width: 380px) {

            .container {
                width: 94%;
                margin: 22px auto;
                padding: 22px 16px;
            }

            h2 {
                font-size: 21px;
            }

            label {
                font-size: 13px;
            }

            .back-link {
                font-size: 13px;
            }

        }

        /* Reduced Motion */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <h2>Edit Admin Profile</h2>

    <?php if ($message !== ""): ?>

        <div class="message <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="form-group">

            <label for="first_name">First Name</label>

            <input
                type="text"
                id="first_name"
                name="first_name"
                value="<?= htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') ?>"
                maxlength="50"
                required
            >

        </div>

        <div class="form-group">

            <label for="last_name">Last Name</label>

            <input
                type="text"
                id="last_name"
                name="last_name"
                value="<?= htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8') ?>"
                maxlength="50"
                required
            >

        </div>

        <div class="form-group">

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                maxlength="100"
                required
            >

        </div>

        <div class="form-group">

            <label for="phone">Phone</label>

            <input
                type="text"
                id="phone"
                name="phone"
                value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>"
                maxlength="15"
                required
            >

        </div>

        <div class="form-group">

            <label for="address">Address</label>

            <textarea
                id="address"
                name="address"
                required
            ><?= htmlspecialchars($address, ENT_QUOTES, 'UTF-8') ?></textarea>

        </div>

        <div class="form-group">

            <label for="city">City</label>

            <input
                type="text"
                id="city"
                name="city"
                value="<?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>"
                maxlength="100"
                required
            >

        </div>

        <button type="submit">
            Update Profile
        </button>

    </form>

    <a href="admin-profile.php" class="back-link">
        Back to My Profile
    </a>

</div>

</body>
</html>

<?php
$conn->close();
?>
