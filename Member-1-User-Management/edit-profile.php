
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
header("Pragma: no-cache");
header("Expires: 0");

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$message_type = "";

// Get current user details
$userId = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email, phone, address, city
     FROM users
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

// Split full name
$nameParts = explode(" ", trim($user["full_name"]), 2);

$firstName = $nameParts[0] ?? "";
$lastName = $nameParts[1] ?? "";

// Process profile update
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validate CSRF token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $message = t("invalid_request");
        $message_type = "error";
    } else {

        $firstName = trim($_POST["first_name"] ?? "");
        $lastName = trim($_POST["last_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $city = trim($_POST["city"] ?? "");

        $fullName = trim($firstName . " " . $lastName);

        // Validate required fields
        if (
            $firstName === "" ||
            $lastName === "" ||
            $email === "" ||
            $phone === "" ||
            $address === "" ||
            $city === ""
        ) {
            $message = t("fill_all_fields");
            $message_type = "error";
        }

        // Validate field lengths
        elseif (
            strlen($firstName) > 100 ||
            strlen($lastName) > 100 ||
            strlen($fullName) > 100 ||
            strlen($email) > 100 ||
            strlen($phone) > 20 ||
            strlen($city) > 100
        ) {
            $message = t("fields_too_long");
            $message_type = "error";
        }

        // Validate email
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = t("invalid_email");
            $message_type = "error";
        }

        else {
            try {

                $updateStmt = $conn->prepare(
                    "UPDATE users
                     SET full_name = ?,
                         email = ?,
                         phone = ?,
                         address = ?,
                         city = ?
                     WHERE user_id = ?"
                );

                $updateStmt->bind_param(
                    "sssssi",
                    $fullName,
                    $email,
                    $phone,
                    $address,
                    $city,
                    $userId
                );

                $updateStmt->execute();
                $updateStmt->close();

                // Update session information
                $_SESSION["full_name"] = $fullName;
                $_SESSION["email"] = $email;

                // Update displayed user information
                $user["full_name"] = $fullName;
                $user["email"] = $email;
                $user["phone"] = $phone;
                $user["address"] = $address;
                $user["city"] = $city;

                $message = t("profile_updated");
                $message_type = "success";

            } catch (mysqli_sql_exception $e) {

                if ($e->getCode() == 1062) {
                    $message = t("email_already_registered");
                } else {
                    $message = t("something_went_wrong");
                }

                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome | <?php echo htmlspecialchars(t("edit_profile")); ?></title>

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
            background: #f1f8f3;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px 15px;
            overflow-x: hidden;
        }

        .profile-box {
            width: 100%;
            max-width: 550px;
            min-width: 0;

            background: white;

            padding: clamp(20px, 5vw, 35px);

            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);

            position: relative;
        }

        .back-btn {
            display: inline-block;

            text-decoration: none;
            color: #2e7d32;

            font-size: 14px;
            font-weight: bold;

            margin-bottom: 25px;

            overflow-wrap: anywhere;
        }

        .back-btn:hover {
            color: #1b5e20;
        }

        .logo {
            text-align: center;
            color: #2e7d32;

            font-size: clamp(21px, 4vw, 25px);
            font-weight: bold;

            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            color: #333;

            font-size: clamp(20px, 4vw, 24px);

            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .description {
            text-align: center;
            color: #777;

            font-size: 14px;
            line-height: 1.6;

            margin-bottom: 25px;
            overflow-wrap: anywhere;
        }

        .language-selector {
            display: flex;
            justify-content: flex-end;

            margin-bottom: 15px;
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

        .form-group {
            width: 100%;
            min-width: 0;

            margin-bottom: 18px;
        }

        .form-group label {
            display: block;

            margin-bottom: 7px;

            color: #444;
            font-size: 14px;
            font-weight: bold;

            overflow-wrap: anywhere;
        }

        .form-group input,
        .form-group textarea {
            display: block;

            width: 100%;
            min-width: 0;
            max-width: 100%;

            padding: 12px;

            border: 1px solid #ccc;
            border-radius: 8px;

            outline: none;

            font-size: 14px;

            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #4caf50;

            box-shadow: 0 0 5px rgba(76, 175, 80, 0.2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 85px;
            line-height: 1.5;
        }

        .update-btn {
            display: block;

            width: 100%;
            min-height: 46px;

            padding: 13px;

            border: none;
            border-radius: 8px;

            background: #4caf50;
            color: white;

            font-size: 16px;
            font-weight: bold;

            cursor: pointer;
            transition: 0.3s;

            overflow-wrap: anywhere;
        }

        .update-btn:hover {
            background: #388e3c;
        }

        .message {
            width: 100%;

            padding: 12px;

            border-radius: 8px;
            margin-top: 18px;

            font-size: 14px;
            line-height: 1.5;
            text-align: center;

            overflow-wrap: anywhere;
        }

        .success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }

        .error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }

        .footer {
            text-align: center;

            color: #888;
            font-size: 12px;
            line-height: 1.5;

            margin-top: 25px;

            overflow-wrap: anywhere;
        }

        /* Tablet */
        @media (max-width: 768px) {

            body {
                align-items: flex-start;
                padding: 35px 20px;
            }

            .profile-box {
                max-width: 550px;
            }

        }

        /* Mobile */
        @media (max-width: 550px) {

            body {
                padding: 20px 12px;
            }

            .profile-box {
                padding: 25px 20px;
                border-radius: 12px;
            }

            .back-btn {
                margin-bottom: 20px;
            }

            .description {
                margin-bottom: 22px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-group input,
            .form-group textarea {
                font-size: 16px;
            }

            .update-btn {
                padding: 13px 10px;
            }

        }

        /* Small mobile */
        @media (max-width: 380px) {

            body {
                padding: 15px 8px;
            }

            .profile-box {
                padding: 22px 15px;
            }

            .logo {
                font-size: 21px;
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

<div class="profile-box">

    <a href="profile.php" class="back-btn">
        &larr; <?php echo htmlspecialchars(t("back_to_profile")); ?>
    </a>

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

    <div class="logo">
        SafeHome
    </div>

    <h2><?php echo htmlspecialchars(t("edit_profile")); ?></h2>

    <p class="description">
        <?php echo htmlspecialchars(t("edit_profile_description")); ?>
    </p>

    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
        >

        <div class="form-group">

            <label for="first_name">
                <?php echo htmlspecialchars(t("first_name")); ?>
            </label>

            <input
                type="text"
                id="first_name"
                name="first_name"
                value="<?php echo htmlspecialchars($firstName); ?>"
                maxlength="100"
                required
            >

        </div>

        <div class="form-group">

            <label for="last_name">
                <?php echo htmlspecialchars(t("last_name")); ?>
            </label>

            <input
                type="text"
                id="last_name"
                name="last_name"
                value="<?php echo htmlspecialchars($lastName); ?>"
                maxlength="100"
                required
            >

        </div>

        <div class="form-group">

            <label for="email">
                <?php echo htmlspecialchars(t("email_address")); ?>
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?php echo htmlspecialchars($user["email"]); ?>"
                maxlength="100"
                required
            >

        </div>

        <div class="form-group">

            <label for="phone">
                <?php echo htmlspecialchars(t("phone_number")); ?>
            </label>

            <input
                type="tel"
                id="phone"
                name="phone"
                value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                maxlength="20"
                required
            >

        </div>

        <div class="form-group">

            <label for="address">
                <?php echo htmlspecialchars(t("address")); ?>
            </label>

            <textarea
                id="address"
                name="address"
                required
            ><?php echo htmlspecialchars($user["address"] ?? ""); ?></textarea>

        </div>

        <div class="form-group">

            <label for="city">
                <?php echo htmlspecialchars(t("city")); ?>
            </label>

            <input
                type="text"
                id="city"
                name="city"
                value="<?php echo htmlspecialchars($user["city"] ?? ""); ?>"
                maxlength="100"
                required
            >

        </div>

        <button type="submit" class="update-btn">
            <?php echo htmlspecialchars(t("update_profile")); ?>
        </button>

    </form>

    <?php if ($message !== ""): ?>

        <div class="message <?php echo htmlspecialchars($message_type); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <div class="footer">
        <?php echo htmlspecialchars(t("user_footer")); ?>
    </div>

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
