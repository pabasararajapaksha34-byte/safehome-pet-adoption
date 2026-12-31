
<?php

require_once __DIR__ . "/../language.php";

// Check whether the user is logged in.
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome | <?= t("user_dashboard") ?></title>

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
            background: #f4f8f5;
            color: #333;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Header */

        header {
            width: 100%;
            background: #075b3b;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        header h1 {
            font-size: clamp(22px, 3vw, 27px);
            overflow-wrap: anywhere;
        }

        .header-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            min-width: 0;
        }

        header a {
            display: inline-block;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 5px;
            text-align: center;
            transition: 0.3s;
            overflow-wrap: anywhere;
        }

        .profile-btn {
            background: #198754;
        }

        .profile-btn:hover {
            background: #146c43;
        }

        .logout-btn {
            background: #d9534f;
        }

        .logout-btn:hover {
            background: #c9302c;
        }

        /* Language Selector */

        .language-selector {
            margin: 0;
        }

        .language-selector select {
            max-width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            background: white;
            color: #333;
        }

        /* Welcome Section */

        .welcome {
            width: 100%;
            text-align: center;
            padding: 65px 8% 35px;
        }

        .welcome h2 {
            color: #075b3b;
            font-size: clamp(24px, 4vw, 32px);
            line-height: 1.4;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .welcome p {
            max-width: 850px;
            margin: 0 auto;
            color: #666;
            font-size: 16px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        /* Dashboard Modules */

        .modules {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 8% 80px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            justify-content: center;
            gap: 30px;
            flex: 1;
        }

        /* Cards */

        .card {
            min-width: 0;
            background: white;
            padding: 40px 25px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 4px 15px #00000012;
            border: 1px solid #e5eee9;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .icon {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .card h3 {
            color: #075b3b;
            font-size: 20px;
            line-height: 1.4;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .card p {
            color: #666;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 25px;
            overflow-wrap: anywhere;
            flex: 1;
        }

        .card a {
            display: inline-block;
            background: #075b3b;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 5px;
            transition: 0.3s;
            overflow-wrap: anywhere;
        }

        .card a:hover {
            background: #06452e;
        }

        /* Footer */

        footer {
            width: 100%;
            background: #075b3b;
            color: white;
            text-align: center;
            padding: 20px 15px;
            margin-top: auto;
        }

        footer p {
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* Tablet */

        @media (max-width: 900px) {

            header {
                padding: 22px 5%;
            }

            .modules {
                padding: 30px 5% 60px;
                gap: 22px;
            }

            .card {
                padding: 35px 20px;
            }

        }

        /* Mobile */

        @media (max-width: 600px) {

            header {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                padding: 22px 5%;
                gap: 18px;
            }

            header h1 {
                font-size: 25px;
            }

            .header-buttons {
                width: 100%;
                justify-content: center;
                gap: 10px;
            }

            header a {
                padding: 10px 16px;
                font-size: 14px;
            }

            .language-selector select {
                padding: 10px;
                font-size: 14px;
            }

            .welcome {
                padding: 45px 6% 25px;
            }

            .welcome h2 {
                font-size: 25px;
            }

            .welcome p {
                font-size: 15px;
            }

            .modules {
                grid-template-columns: minmax(0, 1fr);
                width: 100%;
                padding: 25px 6% 50px;
                gap: 22px;
            }

            .card {
                width: 100%;
                padding: 32px 22px;
            }

            .card h3 {
                font-size: 19px;
            }

            .card p {
                font-size: 14px;
            }

            footer {
                padding: 18px 12px;
            }

        }

        /* Small Mobile */

        @media (max-width: 380px) {

            header {
                padding: 20px 4%;
            }

            .header-buttons {
                gap: 8px;
            }

            header a {
                padding: 9px 12px;
                font-size: 13px;
            }

            .welcome {
                padding: 35px 5% 20px;
            }

            .welcome h2 {
                font-size: 22px;
            }

            .welcome p {
                font-size: 14px;
            }

            .modules {
                padding: 20px 5% 40px;
            }

            .card {
                padding: 28px 17px;
            }

            .icon {
                font-size: 43px;
            }

            .card h3 {
                font-size: 18px;
            }

            .card a {
                padding: 11px 22px;
                font-size: 14px;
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

<header>

    <h1>SafeHome 🐾</h1>

    <div class="header-buttons">

        <form method="GET" action="user-dashboard.php" class="language-selector">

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

        <a href="profile.php" class="profile-btn">
            <?= t("my_profile") ?>
        </a>

        <a href="logout.php" class="logout-btn">
            <?= t("logout") ?>
        </a>

    </div>

</header>

<section class="welcome">

    <h2>
        <?= t("dashboard_welcome") ?>,
        <?= htmlspecialchars($_SESSION["full_name"] ?? "", ENT_QUOTES, 'UTF-8') ?>!
    </h2>

    <p>
        <?= t("dashboard_description") ?>
    </p>

</section>

<section class="modules">

    <div class="card">

        <div class="icon">🐶</div>

        <h3><?= t("pet_management") ?></h3>

        <p>
            <?= t("pet_dashboard_description") ?>
        </p>

        <a href="../Member-2-Pet-Management/customer_pets.php">
    <?= t("explore") ?>
</a>

    </div>

    <div class="card">

        <div class="icon">❤️</div>

        <h3><?= t("adoption_management") ?></h3>

        <p>
            <?= t("adoption_dashboard_description") ?>
        </p>

        <a href="../Member-3-Adoption-Management/adoption/adoption_home.php">
    <?= t("explore") ?>
</a>

    </div>

</section>

<footer>

    <p><?= t("user_footer") ?> 🐾</p>

</footer>

</body>
</html>
