
<?php
require_once __DIR__ . "/../language.php";
require_once "config/database.php";

// Check user login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma", "no-cache");
header("Expires", "0");

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $message = t("invalid_delete_request");
        $message_type = "error";

    } else {

        $password = $_POST["password"] ?? "";
        $user_id = $_SESSION["user_id"];

        try {

            // Get current user's password
            $stmt = $conn->prepare(
                "SELECT password FROM users WHERE user_id = ?"
            );

            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            $stmt->close();

            // Verify password
            if ($user && password_verify($password, $user["password"])) {

                // Delete user account
                $delete = $conn->prepare(
                    "DELETE FROM users WHERE user_id = ?"
                );

                $delete->bind_param("i", $user_id);

                if ($delete->execute() && $delete->affected_rows === 1) {

                    $delete->close();

                    // Destroy session
                    session_unset();
                    session_destroy();

                    header("Location: login.php?deleted=success");
                    exit();

                } else {

                    $delete->close();

                    $message = t("account_deletion_failed");
                    $message_type = "error";
                }

            } else {

                $message = t("incorrect_delete_password");
                $message_type = "error";
            }

        } catch (mysqli_sql_exception $e) {

            $message = t("account_deletion_failed");
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars(t("delete_account_title")); ?> | SafeHome
    </title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
        }

        body {
            width: 100%;
            min-height: 100vh;

            background: #e3f3eb;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 30px 20px;
            overflow-x: hidden;
        }

        .back-btn {
            position: absolute;
            top: 25px;
            left: 25px;

            display: inline-block;

            background: #176b50;
            color: white;

            padding: 10px 20px;

            border: none;
            border-radius: 8px;

            text-decoration: none;
            font-size: 15px;

            cursor: pointer;
            transition: 0.3s;

            max-width: calc(100% - 40px);
            overflow-wrap: anywhere;
        }

        .back-btn:hover {
            background: #10533e;
        }

        .delete-box {
            width: 100%;
            max-width: 440px;
            min-width: 0;

            background: white;

            padding: clamp(25px, 5vw, 40px);

            border-radius: 18px;

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.10);

            text-align: center;
        }

        .logo {
            color: #176b50;

            font-size: clamp(24px, 5vw, 30px);
            font-weight: bold;

            margin-bottom: 25px;

            overflow-wrap: anywhere;
        }

        .warning-icon {
            font-size: clamp(38px, 8vw, 48px);
            margin-bottom: 12px;
        }

        h2 {
            color: #b42318;

            font-size: clamp(20px, 4vw, 25px);

            line-height: 1.4;
            margin-bottom: 15px;

            overflow-wrap: anywhere;
        }

        .description {
            color: #555;

            font-size: 15px;
            line-height: 1.6;

            margin-bottom: 25px;

            overflow-wrap: anywhere;
        }

        .language-selector {
            display: flex;
            justify-content: flex-end;

            margin-bottom: 18px;
        }

        .language-selector select {
            max-width: 100%;

            padding: 8px 10px;

            border: 1px solid #ccc;
            border-radius: 6px;

            background: white;
            cursor: pointer;

            font-size: 14px;
        }

        input[type="password"] {
            display: block;

            width: 100%;
            min-width: 0;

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
            display: block;

            width: 100%;
            min-height: 46px;

            padding: 14px;

            background: #c62828;
            color: white;

            border: none;
            border-radius: 9px;

            font-size: 16px;
            font-weight: bold;

            cursor: pointer;
            transition: 0.3s;

            overflow-wrap: anywhere;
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

            font-size: 14px;

            overflow-wrap: anywhere;
        }

        .cancel-link:hover {
            text-decoration: underline;
        }

        .message {
            width: 100%;

            padding: 12px;

            border-radius: 8px;
            margin-top: 18px;

            font-size: 14px;
            line-height: 1.5;

            overflow-wrap: anywhere;
        }

        .message.error {
            color: #b42318;
            background: #fdecec;
        }

        /* Tablet */
        @media (max-width: 768px) {

            body {
                justify-content: flex-start;
                padding-top: 100px;
            }

            .delete-box {
                max-width: 440px;
            }

        }

        /* Mobile */
        @media (max-width: 550px) {

            body {
                padding: 85px 15px 25px;
            }

            .back-btn {
                position: absolute;

                top: 18px;
                left: 15px;

                padding: 9px 15px;
                font-size: 14px;
            }

            .delete-box {
                padding: 30px 22px;
                border-radius: 14px;
            }

            .description {
                font-size: 14px;
            }

            input[type="password"] {
                font-size: 16px;
            }

        }

        /* Small mobile */
        @media (max-width: 380px) {

            body {
                padding-left: 10px;
                padding-right: 10px;
            }

            .back-btn {
                left: 10px;
                top: 15px;
            }

            .delete-box {
                padding: 25px 16px;
            }

            .logo {
                font-size: 23px;
            }

            h2 {
                font-size: 19px;
            }

            .description {
                font-size: 13px;
            }

            .language-selector select {
                font-size: 13px;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
            }

        }

    </style>

</head>

<body>

    <a href="profile.php" class="back-btn">
        &larr; <?php echo htmlspecialchars(t("back")); ?>
    </a>

    <div class="delete-box">

        <div class="language-selector">

            <select onchange="changeLanguage(this.value)">

                <option value="en" <?php echo $lang === "en" ? "selected" : ""; ?>>
                    English
                </option>

                <option value="si" <?php echo $lang === "si" ? "selected" : ""; ?>>
                    සිංහල
                </option>

                <option value="ta" <?php echo $lang === "ta" ? "selected" : ""; ?>>
                    தமிழ்
                </option>

            </select>

        </div>

        <div class="logo">🐾 SafeHome</div>

        <div class="warning-icon">⚠️</div>

        <h2>
            <?php echo htmlspecialchars(t("delete_account_title")); ?>
        </h2>

        <p class="description">
            <?php echo htmlspecialchars(t("delete_account_description")); ?>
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
                placeholder="<?php echo htmlspecialchars(t("enter_delete_password")); ?>"
                required
                autocomplete="current-password"
            >

            <button
                type="submit"
                class="delete-btn"
                onclick="return confirm(<?php echo htmlspecialchars(json_encode(t("delete_confirmation"))); ?>);"
            >
                <?php echo htmlspecialchars(t("confirm_delete")); ?>
            </button>

        </form>

        <?php if (!empty($message)): ?>

            <p class="message <?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>

        <a href="profile.php" class="cancel-link">
            <?php echo htmlspecialchars(t("cancel_keep_account")); ?>
        </a>

    </div>

    <script>

        function changeLanguage(language) {

            const url = new URL(window.location.href);

            url.searchParams.set("lang", language);

            window.location.href = url.toString();

        }

    </script>

</body>
</html>
