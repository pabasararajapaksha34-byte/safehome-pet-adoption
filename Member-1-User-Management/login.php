

<?php

require_once __DIR__ . "/../language.php";
require_once __DIR__ . "/config/database.php";

// Redirect already logged-in users.
if (isset($_SESSION["user_id"])) {
    header("Location: user-dashboard.php");
    exit();
}

// Prevent browser caching.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT user_id, full_name, email, password, role
         FROM users
         WHERE email = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = (int)$user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            $stmt->close();

            header("Location: user-dashboard.php");
            exit();

        } else {
            $message = t("incorrect_credentials");
        }

    } else {
        $message = t("incorrect_credentials");
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | <?= htmlspecialchars(t("login")) ?></title>

<script>
    // Handle Safari Back-Forward Cache.
    window.addEventListener("pageshow", function (event) {

        if (event.persisted) {
            window.location.reload();
        }

    });
</script>

<style>

/* General Reset */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    width: 100%;
    scroll-behavior: smooth;
}

body {
    width: 100%;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background-color: #f4f6f4;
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
    padding: 25px 20px;
}

.header h1 {
    font-size: clamp(24px, 3vw, 30px);
    margin-bottom: 8px;
}

.header p {
    font-size: 14px;
    line-height: 1.6;
    overflow-wrap: break-word;
}

/* Language Selector */

.language-selector {
    margin-top: 15px;
}

.language-selector select {
    max-width: 100%;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    background-color: white;
    color: #075b3b;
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
    transition: 0.3s;
}

.back-btn:hover {
    background-color: #06452e;
}

/* Login Container */

.login-container {
    width: calc(100% - 40px);
    max-width: 420px;
    background-color: white;
    margin: 30px auto;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.login-container h2 {
    color: #075b3b;
    margin-bottom: 10px;
    font-size: clamp(22px, 2.5vw, 27px);
}

.login-container p {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 25px;
}

/* Input Fields */

input {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 13px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    outline: none;
    font-family: Arial, sans-serif;
    background-color: white;
}

input:focus {
    border-color: #075b3b;
    box-shadow: 0 0 0 2px rgba(7, 91, 59, 0.10);
}

/* Login Button */

.login-btn {
    width: 100%;
    padding: 13px;
    background-color: #075b3b;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.login-btn:hover {
    background-color: #06452e;
}

/* Error Message */

.error {
    color: #d93025;
    margin-top: 15px;
    font-size: 14px;
    line-height: 1.6;
    overflow-wrap: break-word;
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
    overflow-wrap: break-word;
}

/* Tablet */

@media (max-width: 768px) {

    .header {
        padding: 23px 18px;
    }

    .login-container {
        max-width: 420px;
        padding: 30px;
    }

}

/* Mobile */

@media (max-width: 550px) {

    .header {
        padding: 22px 15px;
    }

    .header h1 {
        font-size: 25px;
    }

    .back-btn {
        margin: 18px 15px;
    }

    .login-container {
        width: calc(100% - 30px);
        padding: 25px 20px;
        margin: 15px auto 30px;
    }

    .login-container h2 {
        font-size: 23px;
    }

    input {
        padding: 12px;
        font-size: 16px;
    }

    .login-btn {
        padding: 14px;
        font-size: 15px;
    }

}

/* Small Mobile */

@media (max-width: 380px) {

    .header {
        padding: 20px 12px;
    }

    .header h1 {
        font-size: 23px;
    }

    .login-container {
        width: calc(100% - 24px);
        padding: 22px 15px;
    }

    .login-container h2 {
        font-size: 21px;
    }

    .back-btn {
        margin: 15px 12px;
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

    <p><?= htmlspecialchars(t("animal_home_slogan")) ?></p>

    <!-- Language Selector -->

    <form method="GET" action="login.php" class="language-selector">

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

<a href="../index.php" class="back-btn">
    &larr; <?= htmlspecialchars(t("back")) ?>
</a>

<!-- Login Form -->

<div class="login-container">

    <h2><?= htmlspecialchars(t("welcome_back")) ?></h2>

    <p><?= htmlspecialchars(t("login_description")) ?></p>

    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="<?= htmlspecialchars(t("email_address")) ?>"
            value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
            autocomplete="email"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="<?= htmlspecialchars(t("password")) ?>"
            autocomplete="current-password"
            required
        >

        <button type="submit" class="login-btn">
            <?= htmlspecialchars(t("login")) ?>
        </button>

    </form>

    <?php if (!empty($message)) { ?>

        <div class="error">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php } ?>

</div>

<!-- Footer -->

<div class="footer">

    <p><?= htmlspecialchars(t("registration_footer")) ?></p>

</div>

</body>
</html>
