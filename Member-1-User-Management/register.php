
<?php
require_once __DIR__ . "/../language.php";
require_once "config/database.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = trim($_POST["first_name"] ?? "");
    $lastName = trim($_POST["last_name"] ?? "");
    $name = $firstName . " " . $lastName;

    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");

    if ($password !== $confirm) {

        $message = t("password_mismatch");

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {

            $stmt = $conn->prepare(
                "INSERT INTO users
                (full_name, email, phone, password, address, city)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssssss",
                $name,
                $email,
                $phone,
                $hashedPassword,
                $address,
                $city
            );

            if ($stmt->execute()) {
                $message = t("registration_success");
                $success = true;
            } else {
                $message = t("registration_failed");
            }

            $stmt->close();

        } catch (mysqli_sql_exception $e) {

            $message = t("registration_failed");

        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome | <?= htmlspecialchars(t("registration_title")) ?></title>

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
    padding: 30px 160px 25px 20px;
    position: relative;
}

.header h1 {
    font-size: clamp(24px, 3vw, 30px);
    margin-bottom: 8px;
    overflow-wrap: anywhere;
}

.header p {
    font-size: 14px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* Language Selector */

.language-selector {
    position: absolute;
    top: 12px;
    right: 15px;
    margin: 0;
    padding: 0;
    width: auto;
    z-index: 10;
}

.language-selector select {
    padding: 9px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: white;
    color: #075b3b;
    font-size: 14px;
    cursor: pointer;
    max-width: 100%;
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
    text-align: center;
}

.back-btn:hover {
    background-color: #06452e;
}

/* Registration Container */

.register-container {
    width: min(90%, 650px);
    min-width: 0;
    background-color: white;
    margin: 20px auto 40px;
    padding: clamp(22px, 4vw, 35px);
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.register-container h2 {
    color: #075b3b;
    margin-bottom: 10px;
    font-size: clamp(22px, 2.5vw, 27px);
    overflow-wrap: anywhere;
}

.register-container .description {
    color: #666;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 25px;
    overflow-wrap: anywhere;
}

/* Form Layout */

form {
    width: 100%;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
}

.form-group {
    min-width: 0;
    text-align: left;
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 15px;
    font-weight: bold;
    color: #333;
    overflow-wrap: anywhere;
}

input,
textarea {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
    outline: none;
    background: white;
}

textarea {
    resize: vertical;
    min-height: 90px;
    line-height: 1.5;
}

input:focus,
textarea:focus {
    border-color: #075b3b;
    box-shadow: 0 0 0 2px rgba(7, 91, 59, 0.10);
}

/* Required Fields */

.required-note {
    text-align: left;
    color: #666;
    font-size: 13px;
    margin: 5px 0 20px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

/* Create Account Button */

.register-btn {
    display: block;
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

.register-btn:hover {
    background-color: #06452e;
}

/* Messages */

.message {
    margin-top: 18px;
    padding: 12px;
    border-radius: 5px;
    font-size: 14px;
    color: #d93025;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.success {
    color: #075b3b;
    background: #e4f3e9;
}

/* Login Link */

.login-link {
    margin-top: 22px;
    font-size: 14px;
    color: #555;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.login-link a {
    color: #075b3b;
    font-weight: bold;
    text-decoration: none;
}

.login-link a:hover {
    text-decoration: underline;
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
        padding: 65px 20px 25px;
    }

    .language-selector {
        top: 12px;
        right: 15px;
    }

    .register-container {
        width: 92%;
        max-width: 600px;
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

    .language-selector {
        position: static;
        display: block;
        width: fit-content;
        margin: 15px auto 0;
        transform: none;
    }

    .back-btn {
        margin: 18px 15px;
    }

    .register-container {
        width: calc(100% - 30px);
        padding: 25px 20px;
        margin: 10px auto 30px;
    }

    .register-container h2 {
        font-size: 23px;
    }

    .form-row {
        grid-template-columns: minmax(0, 1fr);
        gap: 0;
    }

    .form-group {
        margin-bottom: 17px;
    }

    input,
    textarea {
        padding: 12px;
        font-size: 16px;
    }

    .register-btn {
        padding: 14px;
        font-size: 15px;
    }

    .login-link {
        font-size: 13px;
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

    .register-container {
        width: calc(100% - 24px);
        padding: 22px 15px;
    }

    .register-container h2 {
        font-size: 21px;
    }

    .form-group label {
        font-size: 14px;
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

    <form method="GET" action="register.php" class="language-selector">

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

<a href="index.php" class="back-btn">
    &larr; <?= htmlspecialchars(t("back")) ?>
</a>

<!-- Registration Form -->

<div class="register-container">

    <h2><?= htmlspecialchars(t("account_title")) ?></h2>

    <p class="description">
        <?= htmlspecialchars(t("registration_description")) ?>
    </p>

    <form method="POST">

        <div class="form-row">

            <div class="form-group">

                <label for="first_name">
                    <?= htmlspecialchars(t("first_name")) ?> *
                </label>

                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    placeholder="<?= htmlspecialchars(t("first_name_placeholder")) ?>"
                    required
                    maxlength="100"
                    autocomplete="given-name"
                    value="<?= htmlspecialchars($_POST["first_name"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
                >

            </div>

            <div class="form-group">

                <label for="last_name">
                    <?= htmlspecialchars(t("last_name")) ?> *
                </label>

                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    placeholder="<?= htmlspecialchars(t("last_name_placeholder")) ?>"
                    required
                    maxlength="100"
                    autocomplete="family-name"
                    value="<?= htmlspecialchars($_POST["last_name"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
                >

            </div>

        </div>

        <div class="form-group">

            <label for="email">
                <?= htmlspecialchars(t("email_address")) ?> *
            </label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="example@gmail.com"
                required
                maxlength="100"
                autocomplete="email"
                value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
            >

        </div>

        <div class="form-group">

            <label for="phone">
                <?= htmlspecialchars(t("phone_number")) ?> *
            </label>

            <input
                type="tel"
                id="phone"
                name="phone"
                placeholder="07XXXXXXXX"
                required
                maxlength="20"
                autocomplete="tel"
                value="<?= htmlspecialchars($_POST["phone"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
            >

        </div>

        <div class="form-group">

            <label for="password">
                <?= htmlspecialchars(t("password")) ?> *
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="<?= htmlspecialchars(t("create_password")) ?>"
                required
                autocomplete="new-password"
            >

        </div>

        <div class="form-group">

            <label for="confirm_password">
                <?= htmlspecialchars(t("confirm_password")) ?> *
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                placeholder="<?= htmlspecialchars(t("confirm_password_placeholder")) ?>"
                required
                autocomplete="new-password"
            >

        </div>

        <div class="form-group">

            <label for="address">
                <?= htmlspecialchars(t("address")) ?> *
            </label>

            <textarea
                id="address"
                name="address"
                placeholder="<?= htmlspecialchars(t("address_placeholder")) ?>"
                required
                autocomplete="street-address"
            ><?= htmlspecialchars($_POST["address"] ?? "", ENT_QUOTES, 'UTF-8') ?></textarea>

        </div>

        <div class="form-group">

            <label for="city">
                <?= htmlspecialchars(t("city")) ?> *
            </label>

            <input
                type="text"
                id="city"
                name="city"
                placeholder="<?= htmlspecialchars(t("city_placeholder")) ?>"
                required
                maxlength="100"
                autocomplete="address-level2"
                value="<?= htmlspecialchars($_POST["city"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
            >

        </div>

        <p class="required-note">
            <?= htmlspecialchars(t("required_fields")) ?>
        </p>

        <button type="submit" class="register-btn">
            <?= htmlspecialchars(t("create_account")) ?>
        </button>

    </form>

    <?php if (!empty($message)) { ?>

        <p class="message <?= $success ? 'success' : '' ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php } ?>

    <div class="login-link">

        <?= htmlspecialchars(t("already_have_account")) ?>

        <a href="login.php">
            <?= htmlspecialchars(t("login_here")) ?>
        </a>

    </div>

</div>

<!-- Footer -->

<div class="footer">

    <p>
        &copy; <?= date("Y") ?>
        <?= htmlspecialchars(t("registration_footer")) ?>
    </p>

</div>

</body>
</html>
