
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

$stmt = $conn->prepare(
    "SELECT full_name, email, phone FROM users WHERE user_id = ?"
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $message = "Invalid request. Please try again.";
        $message_type = "error";

    } else {

        $name = trim($_POST["name"] ?? "");
        $phone = trim($_POST["phone"] ?? "");

        if ($name === "" || $phone === "") {
            $message = "Please fill in all fields.";
            $message_type = "error";

        } elseif (strlen($name) > 100 || strlen($phone) > 20) {
            $message = "Name or phone number is too long.";
            $message_type = "error";

        } else {

            $stmt = $conn->prepare(
                "UPDATE users SET full_name = ?, phone = ?
                 WHERE user_id = ?"
            );

            $stmt->bind_param("ssi", $name, $phone, $user_id);

            if ($stmt->execute()) {

                $_SESSION["full_name"] = $name;

                $message = "Profile updated successfully!";
                $message_type = "success";

                $user["full_name"] = $name;
                $user["phone"] = $phone;

            } else {
                $message = "Profile update failed!";
                $message_type = "error";
            }

            $stmt->close();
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
            border: none;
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

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #176b50;
            box-shadow: 0 0 0 3px rgba(23, 107, 80, 0.12);
        }

        .form-group input:disabled {
            background: #f0f0f0;
            color: #777;
            cursor: not-allowed;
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

        .success {
            color: #176b50;
            background: #e3f3eb;
        }

        .error {
            color: #b42318;
            background: #fdecec;
        }

        .profile-link {
            display: inline-block;
            margin-top: 22px;
            color: #176b50;
            text-decoration: none;
            font-weight: bold;
        }

        .profile-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .back-btn {
                position: static;
                align-self: flex-start;
                margin-bottom: 20px;
            }

            .profile-box {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

    <a href="profile.php" class="back-btn">← Back</a>

    <div class="profile-box">

        <div class="logo">🐾 SafeHome</div>

        <h2>Edit My Profile</h2>

        <p class="description">
            Update your personal information below.
        </p>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
            >

            <div class="form-group">
                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($user["full_name"] ?? ""); ?>"
                    placeholder="Enter your full name"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email Address</label>

                <input
                    type="email"
                    value="<?php echo htmlspecialchars($user["email"] ?? ""); ?>"
                    disabled
                >
            </div>

            <div class="form-group">
                <label>Phone Number</label>

                <input
                    type="text"
                    name="phone"
                    value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                    placeholder="Enter your phone number"
                    maxlength="20"
                    required
                >
            </div>

            <button type="submit" class="update-btn">
                Update Profile
            </button>

        </form>

        <?php if (!empty($message)): ?>
            <p class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <a href="profile.php" class="profile-link">
            Back to Profile
        </a>

    </div>

</body>
</html>
