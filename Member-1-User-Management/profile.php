
<?php

require_once __DIR__ . "/../language.php";
require_once "config/database.php";

// Check whether the user is logged in.
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Prevent browser from showing an outdated cached profile page.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Get the latest user details from the database.
$userId = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email, phone, address, city
     FROM users
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();

// Update session details.
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | <?= t("my_profile") ?></title>

<script>
    // If the browser Back button is used, return to dashboard.
    history.pushState(null, "", location.href);

    window.addEventListener("popstate", function () {
        window.location.replace("user-dashboard.php");
    });
</script>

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
    background-color: #f4f6f4;
    color: #333;
    display: flex;
    flex-direction: column;
    overflow-x: hidden;
}

/* Header */

.header {
    width: 100%;
    background-color: #075b3b;
    color: white;
    text-align: center;
    padding: 25px 15px;
}

.header h1 {
    font-size: clamp(24px, 3vw, 30px);
    margin-bottom: 8px;
}

.header p {
    font-size: 14px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* Language Selector */

.language-selector {
    margin-top: 15px;
}

.language-selector select {
    max-width: 100%;
    padding: 9px 12px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
}

/* Back Button */

.back-btn {
    display: inline-block;
    align-self: flex-start;
    margin: 20px;
    padding: 10px 20px;
    background-color: #075b3b;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
    text-align: center;
    transition: 0.3s;
}

.back-btn:hover {
    background-color: #06452e;
}

/* Profile Container */

.profile-container {
    width: 90%;
    max-width: 500px;
    min-width: 0;
    background-color: white;
    margin: 10px auto 40px;
    padding: clamp(25px, 4vw, 35px);
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.profile-container h2 {
    color: #075b3b;
    font-size: clamp(22px, 3vw, 26px);
    margin-bottom: 20px;
    overflow-wrap: anywhere;
}

.profile-container > p {
    font-size: 15px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

/* Profile Icon */

.profile-icon {
    font-size: 55px;
    margin-bottom: 15px;
}

/* User Information */

.user-info {
    width: 100%;
    min-width: 0;
    background-color: #f4f6f4;
    padding: 18px;
    border-radius: 7px;
    margin-top: 20px;
    text-align: left;
}

.user-info p {
    color: #444;
    font-size: 14px;
    margin: 13px 0;
    overflow-wrap: anywhere;
    word-break: break-word;
    line-height: 1.6;
}

/* Buttons */

.btn {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 13px 15px;
    margin-top: 15px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    font-size: 15px;
    font-weight: bold;
    line-height: 1.5;
    overflow-wrap: anywhere;
    transition: 0.3s;
}

.edit-btn {
    background-color: #075b3b;
}

.edit-btn:hover {
    background-color: #06452e;
}

.password-btn {
    background-color: #2874a6;
}

.password-btn:hover {
    background-color: #1b4f72;
}

.logout-btn {
    background-color: #c0392b;
}

.logout-btn:hover {
    background-color: #922b21;
}

/* Footer */

.footer {
    width: 100%;
    background-color: #075b3b;
    color: white;
    text-align: center;
    padding: 18px 15px;
    margin-top: auto;
    font-size: 13px;
}

.footer p {
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* Tablet */

@media (max-width: 768px) {

    .header {
        padding: 23px 15px;
    }

    .profile-container {
        width: 85%;
    }

}

/* Mobile */

@media (max-width: 550px) {

    .header {
        padding: 22px 12px;
    }

    .header h1 {
        font-size: 25px;
    }

    .back-btn {
        margin: 17px 15px;
        padding: 10px 16px;
    }

    .profile-container {
        width: calc(100% - 30px);
        margin: 10px auto 30px;
        padding: 25px 20px;
    }

    .profile-container h2 {
        font-size: 23px;
    }

    .profile-container > p {
        font-size: 14px;
    }

    .profile-icon {
        font-size: 48px;
    }

    .user-info {
        padding: 15px;
    }

    .user-info p {
        font-size: 14px;
        line-height: 1.7;
    }

    .btn {
        padding: 13px;
        font-size: 14px;
    }

    .footer {
        padding: 17px 12px;
    }

}

/* Small Mobile */

@media (max-width: 380px) {

    .header {
        padding: 20px 10px;
    }

    .header h1 {
        font-size: 23px;
    }

    .back-btn {
        margin: 15px 12px;
        font-size: 13px;
    }

    .profile-container {
        width: calc(100% - 24px);
        padding: 22px 15px;
    }

    .profile-container h2 {
        font-size: 21px;
    }

    .user-info {
        padding: 13px;
    }

    .user-info p {
        font-size: 13px;
    }

    .btn {
        font-size: 13px;
        padding: 12px 10px;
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

<!-- Header -->

<div class="header">

    <h1>🐾 SafeHome</h1>

    <p><?= t("animal_home_slogan") ?></p>

    <!-- Language Selector -->

    <form method="GET" action="profile.php" class="language-selector">

        <select name="lang" onchange="this.form.submit()">

            <option value="en" <?= $lang === "en" ? "selected" : "" ?>>
                English
            </option>

            <option value="si" <?= $lang === "si" ? "selected" : "" ?>>
                සිංහල
            </option>

            <option value="ta" <?= $lang === "ta" ? "selected" : "" ?>>
                தமிழ்
            </option>

        </select>

    </form>

</div>

<!-- Back Button -->

<a href="user-dashboard.php" class="back-btn">
    ← <?= t("back_to_dashboard") ?>
</a>

<!-- Profile Container -->

<div class="profile-container">

    <div class="profile-icon">👤</div>

    <h2><?= t("my_profile") ?></h2>

    <p>
        <?= t("welcome") ?>,

        <strong>
            <?= htmlspecialchars($user["full_name"], ENT_QUOTES, 'UTF-8') ?>
        </strong>!
    </p>

    <!-- User Information -->

    <div class="user-info">

        <p>
            <strong><?= t("full_name") ?>:</strong>
            <?= htmlspecialchars($user["full_name"], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            <strong><?= t("email_address") ?>:</strong>
            <?= htmlspecialchars($user["email"], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            <strong><?= t("phone_number") ?>:</strong>
            <?= htmlspecialchars($user["phone"], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            <strong><?= t("address") ?>:</strong>
            <?= htmlspecialchars($user["address"] ?? t("not_provided"), ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            <strong><?= t("city") ?>:</strong>
            <?= htmlspecialchars($user["city"] ?? t("not_provided"), ENT_QUOTES, 'UTF-8') ?>
        </p>

    </div>

    <!-- Profile Actions -->

    <a href="edit-profile.php" class="btn edit-btn">
        <?= t("edit_profile") ?>
    </a>

    <a href="change-password.php" class="btn password-btn">
        <?= t("change_password") ?>
    </a>

    <a href="logout.php" class="btn logout-btn">
        <?= t("logout") ?>
    </a>

</div>

<!-- Footer -->

<div class="footer">

    <p><?= t("user_footer") ?></p>

</div>

</body>
</html>
