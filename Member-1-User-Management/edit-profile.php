
<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$message_type = "";

$user_id = $_SESSION["user_id"];

// Get current user details
$stmt = $conn->prepare(
    "SELECT full_name, email, phone, address, city
     FROM users
     WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// Separate existing full name into first and last name
$nameParts = explode(" ", trim($user["full_name"]), 2);

$firstName = $nameParts[0] ?? "";
$lastName = $nameParts[1] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $message = "Invalid request. Please try again.";
        $message_type = "error";

    } else {

        $firstName = trim($_POST["first_name"] ?? "");
        $lastName = trim($_POST["last_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $city = trim($_POST["city"] ?? "");

        $fullName = $firstName . " " . $lastName;

        // Validation
        if (
            $firstName === "" ||
            $lastName === "" ||
            $email === "" ||
            $phone === "" ||
            $address === "" ||
            $city === ""
        ) {
            $message = "Please fill in all fields.";
            $message_type = "error";

        } elseif (
            strlen($firstName) > 100 ||
            strlen($lastName) > 100 ||
            strlen($fullName) > 100 ||
            strlen($email) > 100 ||
            strlen($phone) > 20 ||
            strlen($city) > 100
        ) {
            $message = "One or more fields are too long.";
            $message_type = "error";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";
            $message_type = "error";

        } else {

            try {

                $stmt = $conn->prepare(
                    "UPDATE users
                     SET full_name = ?,
                         email = ?,
                         phone = ?,
                         address = ?,
                         city = ?
                     WHERE user_id = ?"
                );

                $stmt->bind_param(
                    "sssssi",
                    $fullName,
                    $email,
                    $phone,
                    $address,
                    $city,
                    $user_id
                );

                if ($stmt->execute()) {

                    // Update session details
                    $_SESSION["full_name"] = $fullName;
                    $_SESSION["email"] = $email;

                    // Update displayed values
                    $user["full_name"] = $fullName;
                    $user["email"] = $email;
                    $user["phone"] = $phone;
                    $user["address"] = $address;
                    $user["city"] = $city;

                    $message = "Profile updated successfully!";
                    $message_type = "success";

                } else {
                    $message = "Profile update failed!";
                    $message_type = "error";
                }

                $stmt->close();

            } catch (mysqli_sql_exception $e) {

                if ($e->getCode() == 1062) {
                    $message = "This email address is already registered.";
                } else {
                    $message = "Something went wrong. Please try again.";
                }

                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome | Edit Profile</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #e3f3eb;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
        }

        .back-btn {
            position: absolute;
            top: 25px;
            left: 25px;
            background: #176b50;
            color: white;
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #10533e;
        }

        .profile-box {
            width: 100%;
            max-width: 460px;
            background: white;
            padding: 40px 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.10);
            text-align: center;
        }

        .logo {
            color: #176b50;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        h2 {
            color: #176b50;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .description {
            color: #666;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #176b50;
            box-shadow: 0 0 0 3px rgba(23, 107, 80, 0.12);
        }

        .update-btn {
            width: 100%;
            padding: 14px;
            background: #176b50;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .update-btn:hover {
            background: #10533e;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            margin-top: 18px;
            font-size: 14px;
        }
