
<?php
require_once __DIR__ . "/../language.php";
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars(t("user_management")) ?> - SafeHome</title>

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
            background: #e3f3eb;
            color: #333;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Header */

        header {
            width: 100%;
            background: #176b50;
            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
            position: relative;
            z-index: 5;
        }

        header h2 {
            font-size: clamp(22px, 2.5vw, 27px);
            white-space: nowrap;
        }

        /* Navigation */

        nav {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            padding: 9px 13px;
            border-radius: 7px;
            transition: 0.3s;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        /* Language Selector */

        .language-selector {
            display: flex;
            align-items: center;
        }

        .language-selector select {
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            background: white;
            color: #176b50;
            font-size: 14px;
            cursor: pointer;
            max-width: 100%;
        }

        /* Welcome Section */

        .welcome {
            width: 100%;
            background: linear-gradient(135deg, #d2ebdd, #eaf8ef);
            text-align: center;
            padding: 65px 7%;
            position: relative;
        }

        .welcome h1 {
            color: #176b50;
            font-size: clamp(28px, 3.5vw, 38px);
            margin-bottom: 18px;
            line-height: 1.3;
            overflow-wrap: break-word;
        }

        .welcome p {
            color: #444;
            font-size: clamp(15px, 1.5vw, 17px);
            line-height: 1.7;
            margin-bottom: 8px;
            overflow-wrap: break-word;
        }

        /* Features Section */

        .features {
            width: 100%;
            padding: 55px 7%;
            text-align: center;
            flex: 1;
        }

        .features h2 {
            color: #176b50;
            font-size: clamp(23px, 2.5vw, 29px);
            margin-bottom: 35px;
        }

        /* Cards Grid */

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 350px));
            justify-content: center;
            gap: 25px;
            width: 100%;
            max-width: 1100px;
            margin: auto;
        }

        .card {
            min-width: 0;
            background: white;
            padding: 35px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 9px 24px rgba(0, 0, 0, 0.12);
        }

        .card h3 {
            color: #176b50;
            font-size: clamp(19px, 2vw, 23px);
            margin-bottom: 15px;
            overflow-wrap: break-word;
        }

        .card p {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 25px;
            overflow-wrap: break-word;
            flex: 1;
        }

        .card a {
            display: inline-block;
            max-width: 100%;
            background: #176b50;
            color: white;
            text-decoration: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
            overflow-wrap: break-word;
        }

        .card a:hover {
            background: #10533e;
        }

        /* Footer */

        footer {
            width: 100%;
            background: #176b50;
            color: white;
            text-align: center;
            padding: 20px 15px;
            margin-top: auto;
            font-size: 14px;
        }

        footer p {
            line-height: 1.7;
            overflow-wrap: break-word;
        }

        /* Tablet */

        @media (max-width: 900px) {

            header {
                padding: 18px 5%;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 350px));
                justify-content: center;
                gap: 20px;
            }

            .welcome {
                padding: 55px 5%;
            }

            .features {
                padding: 45px 5%;
            }
        }

        /* Mobile */

        @media (max-width: 600px) {

            header {
                flex-direction: column;
                text-align: center;
                justify-content: center;
                padding: 20px 15px;
                gap: 15px;
            }

            header h2 {
                font-size: 25px;
            }

            nav {
                width: 100%;
                gap: 8px;
            }

            nav a {
                font-size: 14px;
                padding: 8px 10px;
            }

            .language-selector select {
                padding: 8px 10px;
                font-size: 13px;
            }

            .welcome {
                padding: 45px 20px;
            }

            .welcome h1 {
                font-size: 28px;
                margin-bottom: 15px;
            }

            .welcome p {
                font-size: 15px;
            }

            .features {
                padding: 40px 20px;
            }

            .features h2 {
                font-size: 24px;
                margin-bottom: 25px;
            }

            .cards {
                grid-template-columns: 1fr;
                gap: 20px;
                max-width: 420px;
            }

            .card {
                padding: 30px 22px;
            }

            .card h3 {
                font-size: 22px;
            }

            .card p {
                font-size: 14px;
            }

            .card a {
                padding: 11px 20px;
            }

            footer {
                padding: 20px 15px;
                font-size: 13px;
            }
        }

        /* Small Mobile */

        @media (max-width: 380px) {

            header {
                padding: 18px 10px;
            }

            nav {
                gap: 5px;
            }

            nav a {
                font-size: 13px;
                padding: 7px 8px;
            }

            .welcome {
                padding: 40px 15px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .features {
                padding: 35px 15px;
            }

            .card {
                padding: 25px 18px;
            }
        }

        /* Reduced Motion */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation: none !important;
                transition: none !important;
            }
        }

    </style>
</head>

<body>

    <!-- Header -->

    <header>

        <h2>SafeHome 🐾</h2>

        <nav>

            <a href="../index.php">
                <?= htmlspecialchars(t("main_home")) ?>
            </a>

            <a href="index.php">
                <?= htmlspecialchars(t("user_management")) ?>
            </a>

            <form method="GET" action="index.php" class="language-selector">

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

        </nav>

    </header>

    <!-- Welcome Section -->

    <section class="welcome">

        <h1>
            <?= htmlspecialchars(t("user_management")) ?>
        </h1>

        <p>
            <?= htmlspecialchars(t("user_welcome")) ?>
        </p>

        <p>
            <?= htmlspecialchars(t("user_description")) ?>
        </p>

    </section>

    <!-- Features Section -->

    <section class="features">

        <h2>
            <?= htmlspecialchars(t("user_services")) ?>
        </h2>

        <div class="cards">

            <!-- Register Card -->

            <div class="card">

                <h3>
                    <?= htmlspecialchars(t("register")) ?>
                </h3>

                <p>
                    <?= htmlspecialchars(t("register_description")) ?>
                </p>

                <a href="register.php">
                    <?= htmlspecialchars(t("register_now")) ?>
                </a>

            </div>

            <!-- Login Card -->

            <div class="card">

                <h3>
                    <?= htmlspecialchars(t("login")) ?>
                </h3>

                <p>
                    <?= htmlspecialchars(t("login_description")) ?>
                </p>

                <a href="login.php">
                    <?= htmlspecialchars(t("login_now")) ?>
                </a>

            </div>

            <!-- My Profile Card -->

            <?php if (isset($_SESSION["user_id"])) { ?>

                <div class="card">

                    <h3>
                        <?= htmlspecialchars(t("my_profile")) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars(t("profile_description")) ?>
                    </p>

                    <a href="profile.php">
                        <?= htmlspecialchars(t("view_profile")) ?>
                    </a>

                </div>

            <?php } ?>

        </div>

    </section>

    <!-- Footer -->

    <footer>

        <p>
            &copy; <?= date("Y") ?>
            <?= htmlspecialchars(t("user_footer")) ?>
        </p>

    </footer>

</body>
</html>
