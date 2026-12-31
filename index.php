
<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/language.php";

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome - Pet Care & Adoption</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f9f7;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navigation */
        nav {
            background: #176b50;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 3px 12px #00000015;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            font-size: 27px;
            font-weight: bold;
        }

        nav .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #b9e8d1;
        }

        /* Language Selector */
        .language-selector {
            display: flex;
            align-items: center;
        }

        .language-selector select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: white;
            color: #176b50;
            font-size: 14px;
            cursor: pointer;
            max-width: 100%;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(135deg, #e3f3eb, #d3ebdf);
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .hero h1 {
            font-size: clamp(28px, 4vw, 46px);
            color: #176b50;
            margin-bottom: 22px;
            max-width: 100%;
        }

        .hero p {
            font-size: clamp(14px, 1.5vw, 17px);
            line-height: 1.8;
            color: #555;
            margin-bottom: 32px;
            max-width: 850px;
            padding: 0 10px;
        }

        .hero a {
            display: inline-block;
            background: #176b50;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .hero a:hover {
            background: #10543e;
            transform: translateY(-3px);
        }

        /* Footer */
        footer {
            background: #176b50;
            color: white;
            text-align: center;
            padding: 25px 15px;
            margin-top: 20px;
        }

        footer p {
            font-size: 14px;
            line-height: 1.6;
        }

        /* Tablet Screens */
        @media (max-width: 900px) {

            nav {
                padding: 20px 5%;
            }

            nav h2 {
                font-size: 24px;
            }

            nav .nav-links {
                gap: 20px;
            }

            .hero {
                padding: 80px 25px;
            }

        }

        /* Mobile Screens */
        @media (max-width: 600px) {

            nav {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 18px;
                padding: 20px 15px;
            }

            nav h2 {
                font-size: 25px;
            }

            nav .nav-links {
                width: 100%;
                gap: 15px;
                flex-direction: column;
                justify-content: center;
            }

            nav a {
                font-size: 14px;
            }

            .language-selector {
                justify-content: center;
                width: 100%;
            }

            .language-selector select {
                padding: 9px 15px;
                font-size: 14px;
            }

            .hero {
                padding: 65px 18px;
            }

            .hero h1 {
                font-size: 30px;
                margin-bottom: 18px;
            }

            .hero p {
                font-size: 14px;
                line-height: 1.8;
                margin-bottom: 25px;
            }

            .hero a {
                padding: 13px 23px;
                font-size: 14px;
            }

            footer {
                padding: 20px 12px;
            }

            footer p {
                font-size: 12px;
            }

        }

        /* Very Small Mobile Screens */
        @media (max-width: 360px) {

            nav h2 {
                font-size: 22px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .hero p {
                font-size: 13px;
            }

            .hero a {
                padding: 12px 18px;
                font-size: 13px;
            }

        }

    </style>
</head>

<body>

<!-- Navigation -->
<nav>

    <h2>SafeHome 🐾</h2>

    <div class="nav-links">

        <a href="/safehome/index.php">
            <?= htmlspecialchars(t("home"), ENT_QUOTES, 'UTF-8') ?>
        </a>

        <a href="/safehome/Member-1-User-Management/admin-login.php">
            <?= htmlspecialchars(t("admin_login"), ENT_QUOTES, 'UTF-8') ?>
        </a>

        <!-- Language Selector -->
        <form method="GET" action="/safehome/index.php" class="language-selector">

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

</nav>

<!-- Hero Section -->
<section class="hero">

    <h1>
        <?= htmlspecialchars(t("hero_title"), ENT_QUOTES, 'UTF-8') ?>
    </h1>

    <p>
        <?= htmlspecialchars(t("hero_description"), ENT_QUOTES, 'UTF-8') ?>
        <br>
        <?= htmlspecialchars(t("hero_subtitle"), ENT_QUOTES, 'UTF-8') ?>
    </p>

    <!-- Direct Member 1 Login -->
    <a href="/safehome/Member-1-User-Management/login.php">
        <?= htmlspecialchars(t("explore_services"), ENT_QUOTES, 'UTF-8') ?>
    </a>

</section>

<!-- Footer -->
<footer>

    <p>
        &copy; <?= date("Y") ?>
        <?= htmlspecialchars(t("footer_text"), ENT_QUOTES, 'UTF-8') ?> 🐾
    </p>

</footer>

</body>
</html>
