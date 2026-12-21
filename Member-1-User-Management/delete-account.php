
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verify CSRF token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $message = "Invalid request. Please try again.";
    } else {

        $password = $_POST["password"] ?? "";
        $user_id = $_SESSION["user_id"];

        $stmt = $conn->prepare(
            "SELECT password FROM users WHERE id = ?"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {

            $delete = $conn->prepare(
                "DELETE FROM users WHERE id = ?"
            );
            $delete->bind_param("i", $user_id);

            if ($delete->execute()) {
                $delete->close();

                session_unset();
                session_destroy();

                header("Location: login.php?deleted=success");
                exit();

            } else {
                $message = "Account deletion failed!";
                $delete->close();
            }

        } else {
            $message = "Incorrect password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Account | SafeHome</title>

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
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #10533e;
        }

        .delete-box {
            width: 100%;
            max-width: 440px;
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

        .warning-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        h2 {
            color: #b42318;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .description {
            color: #555;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            margin-bottom: 18px;
        }

        input[type="password"]:focus {
            border-color: #176b50;
            box-shadow: 0 0 0 3px rgba(23, 107, 80, 0.12);
        }

        .delete-btn {
            width: 100%;
            padding: 14px;
            background: #c62828;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #a51d1d;
        }

        .cancel-link {
            display: inline-block;
            margin-top: 22px;
            color: #176b50;
            text-decoration: none;
            font-weight: bold;
        }

        .cancel-link:hover {
            text-decoration: underline;
        }

        .message {
            color: #b42318;
            background: #fdecec;
            padding: 10px;
            border-radius: 8px;
            margin-top: 18px;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .back-btn {
                position: static;
                align-self: flex-start;
                margin-bottom: 20px;
            }

            .delete-box {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

    <a href="profile.php" class="back-btn">← Back</a>

    <div class="delete-box">

        <div class="logo">🐾 SafeHome</div>

        <div class="warning-icon">⚠️</div>

        <h2>Delete Account</h2>

        <p class="description">
            Are you sure you want to permanently delete your account?
            This action cannot be undone.
        </p>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
            >

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button
                type="submit"
                class="delete-btn"
                onclick="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');"
            >
                Confirm Delete
            </button>

        </form>

        <?php if (!empty($message)): ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <a href="profile.php" class="cancel-link">
            Cancel and Keep My Account
        </a>

    </div>

</body>
</html>
