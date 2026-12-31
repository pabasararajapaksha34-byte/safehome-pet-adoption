
<?php
session_start();

$isLoggedIn = isset($_SESSION["user_id"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome | Pet Adoption</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #eaf5ee;
            color: #263b31;
            overflow-x: hidden;
        }

        /* =========================
           NAVIGATION BAR
        ========================= */

        .navbar {
            background-color: #176b4a;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 27px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #b8f2ce;
        }

        .login-btn {
            background-color: white;
            color: #176b4a !important;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
        }

        .login-btn:hover {
            background-color: #d5f3df;
        }


        /* =========================
           HERO SECTION
        ========================= */

        .hero {
            min-height: 520px;
            padding: 80px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            flex-wrap: wrap;
        }

        .hero-content {
            flex: 1;
            min-width: 280px;
        }

        .hero-content h1 {
            font-size: 48px;
            color: #176b4a;
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .hero-content p {
            font-size: 18px;
            line-height: 1.7;
            color: #52665b;
            margin-bottom: 30px;
            max-width: 550px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 14px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .primary-btn {
            background-color: #176b4a;
            color: white;
        }

        .primary-btn:hover {
            background-color: #105338;
            transform: translateY(-3px);
        }

        .secondary-btn {
            border: 2px solid #176b4a;
            color: #176b4a;
        }

        .secondary-btn:hover {
            background-color: #176b4a;
            color: white;
        }

        .hero-image {
            flex: 1;
            min-width: 280px;
            text-align: center;
        }

        .hero-image .pet-picture {
            font-size: 160px;
            background-color: white;
            display: inline-flex;
            width: 300px;
            height: 300px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }


        /* =========================
           COMMON SECTION STYLES
        ========================= */

        .section {
            padding: 75px 7%;
            text-align: center;
        }

        .section-title {
            font-size: 35px;
            color: #176b4a;
            margin-bottom: 15px;
        }

        .section-description {
            color: #64756b;
            font-size: 16px;
            line-height: 1.7;
            max-width: 650px;
            margin: 0 auto 40px;
        }


        /* =========================
           ADOPTION SERVICES SECTION
        ========================= */

        .services {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 25px;
        }

        .service-card {
            background-color: white;
            padding: 35px 25px;
            border-radius: 15px;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .service-icon {
            font-size: 45px;
            margin-bottom: 18px;
        }

        .service-card h3 {
            color: #176b4a;
            margin-bottom: 12px;
            font-size: 21px;
        }

        .service-card p {
            color: #64756b;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-link {
            color: #176b4a;
            text-decoration: none;
            font-weight: bold;
            margin-top: auto;
            transition: 0.3s;
        }

        .card-link:hover {
            color: #105338;
            text-decoration: underline;
        }


        /* =========================
           WHY ADOPT FROM SAFEHOME
        ========================= */

        .why-adopt {
            background-color: white;
        }

        .service-container {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 25px;
        }

        .why-adopt .service-card {
            background-color: #eaf5ee;
        }


        /* =========================
           HOW ADOPTION WORKS
        ========================= */

        .steps-container {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(200px, 1fr)
            );
            gap: 25px;
        }

        .step-card {
            background-color: white;
            padding: 30px 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .step-number {
            background-color: #176b4a;
            color: white;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
            font-weight: bold;
            margin: 0 auto 18px;
        }

        .step-card h3 {
            color: #176b4a;
            margin-bottom: 12px;
        }

        .step-card p {
            color: #64756b;
            line-height: 1.6;
        }


        /* =========================
           CALL TO ACTION
        ========================= */

        .cta {
            background-color: #176b4a;
            color: white;
            padding: 65px 7%;
            text-align: center;
        }

        .cta h2 {
            font-size: 34px;
            margin-bottom: 18px;
        }

        .cta p {
            font-size: 17px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .cta .btn {
            background-color: white;
            color: #176b4a;
        }

        .cta .btn:hover {
            background-color: #d5f3df;
            transform: translateY(-3px);
        }


        /* =========================
           FOOTER
        ========================= */

        footer {
            background-color: #104b35;
            color: white;
            text-align: center;
            position: relative;
            padding: 30px 7%;
        }

        .footer-content {
            position: relative;
            z-index: 1;
        }

        footer p {
            line-height: 1.7;
            font-size: 14px;
        }


        /* =========================
           ANIMALS - FOOTER AREA
        ========================= */

        .walking-pet {
            position: absolute;
            bottom: calc(100% - 45px);
            width: 135px;
            height: 80px;
            pointer-events: none;
            z-index: 3;
        }

        .dog {
            left: -145px;
            animation: dogWalkAcross 14s linear infinite;
        }

        .cat {
            right: -145px;
            animation: catWalkAcross 14s linear infinite;
        }

        .animal-svg {
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        .dog .animal-svg {
            animation: bodyBounce 0.45s ease-in-out infinite alternate;
        }

        .cat .animal-svg {
            transform-origin: center;
            animation: catBounce 0.45s ease-in-out infinite alternate;
        }

        .leg {
            transform-box: fill-box;
            transform-origin: 50% 0%;
            animation: legWalk 0.45s ease-in-out infinite alternate;
        }

        .leg-2,
        .leg-3 {
            animation-delay: -0.45s;
        }

        @keyframes legWalk {
            from {
                transform: rotate(22deg);
            }

            to {
                transform: rotate(-22deg);
            }
        }

        @keyframes bodyBounce {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-3px);
            }
        }

        @keyframes catBounce {
            from {
                transform: scaleX(-1) translateY(0);
            }

            to {
                transform: scaleX(-1) translateY(-3px);
            }
        }

        @keyframes dogWalkAcross {
            from {
                left: -145px;
            }

            to {
                left: calc(100% + 145px);
            }
        }

        @keyframes catWalkAcross {
            from {
                right: -145px;
            }

            to {
                right: calc(100% + 145px);
            }
        }


        /* =========================
           RESPONSIVE DESIGN
        ========================= */

        @media (max-width: 768px) {

            .navbar {
                justify-content: center;
                text-align: center;
            }

            .nav-links {
                justify-content: center;
                gap: 15px;
            }

            .hero {
                text-align: center;
                padding: 55px 6%;
            }

            .hero-content h1 {
                font-size: 36px;
            }

            .hero-content p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image .pet-picture {
                width: 230px;
                height: 230px;
                font-size: 120px;
            }

            .section-title {
                font-size: 28px;
            }

            .cta h2 {
                font-size: 27px;
            }

            .walking-pet {
                width: 105px;
                height: 65px;
            }

        }

    </style>

</head>

<body>


    <!-- NAVIGATION BAR -->

    <nav class="navbar">

        <a href="adoption_home.php" class="logo">
            SafeHome 🐾
        </a>

        <div class="nav-links">
    <a href="../../index.php">SafeHome Home</a>
    <a href="adoption_home.php">Home</a>
    <a href="available_pets.php">Available Pets</a>

            <?php if ($isLoggedIn): ?>

                <a href="my_requests.php">My Requests</a>

            <?php endif; ?>

            <?php if (!$isLoggedIn): ?>

                <a href="../../Member-1-User-Management/login.php" class="login-btn">
                    Login
                </a>

            <?php endif; ?>

        </div>

    </nav>


    <!-- HERO SECTION -->

    <section class="hero">

        <div class="hero-content">

            <h1>
                Give Them a Home,
                Give Them Love.
            </h1>

            <p>
                Every pet deserves a loving family and a safe place
                to call home. Find your perfect companion and give
                an adorable animal a second chance at happiness.
            </p>

            <div class="hero-buttons">

                <a href="available_pets.php" class="btn primary-btn">
                    Explore Pets
                </a>

                <?php if ($isLoggedIn): ?>

                    <a href="my_requests.php" class="btn secondary-btn">
                        My Requests
                    </a>

                <?php else: ?>

                    <a href="../../Member-1-User-Management/login.php" class="btn secondary-btn">
                        Join Us
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <div class="hero-image">

            <div class="pet-picture">
                🐶
            </div>

        </div>

    </section>


    <!-- ADOPTION SERVICES SECTION -->

    <section class="section">

        <h2 class="section-title">
            Adoption Services
        </h2>

        <p class="section-description">
            Everything you need to begin your pet adoption journey.
        </p>


        <div class="services">

            <!-- Available Pets -->

            <div class="service-card">

                <div class="service-icon">
                    🐾
                </div>

                <h3>Available Pets</h3>

                <p>
                    Explore our available pets and find the perfect
                    companion for your family.
                </p>

                <a href="available_pets.php" class="card-link">
                    View Pets →
                </a>

            </div>


            <!-- Adoption Application -->

            <div class="service-card">

                <div class="service-icon">
                    📝
                </div>

                <h3>Adoption Application</h3>

                <p>
                    Submit your adoption application and tell us
                    why you want to welcome a pet into your home.
                </p>

                <?php if ($isLoggedIn): ?>

                    <a href="available_pets.php" class="card-link">
                        Apply Now →
                    </a>

                <?php else: ?>

                    <a href="../../Member-1-User-Management/login.php" class="card-link">
                        Login to Apply →
                    </a>

                <?php endif; ?>

            </div>


            <!-- My Requests -->

            <div class="service-card">

                <div class="service-icon">
                    📋
                </div>

                <h3>My Requests</h3>

                <p>
                    Check your submitted adoption applications
                    and follow their current status.
                </p>

                <?php if ($isLoggedIn): ?>

                    <a href="my_requests.php" class="card-link">
                        Check Requests →
                    </a>

                <?php else: ?>

                    <a href="../../Member-1-User-Management/login.php" class="card-link">
                        Login to View →
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!-- WHY ADOPT FROM SAFEHOME SECTION -->

    <section class="section why-adopt">

        <h2 class="section-title">
            Why Adopt From SafeHome?
        </h2>

        <p class="section-description">
            We make pet adoption simple, safe and meaningful.
            Our goal is to connect loving families with pets
            waiting for a forever home.
        </p>

        <div class="service-container">

            <div class="service-card">

                <div class="service-icon">🐾</div>

                <h3>Find Your Companion</h3>

                <p>
                    Explore different pets and find a companion
                    that matches your lifestyle.
                </p>

            </div>

            <div class="service-card">

                <div class="service-icon">❤️</div>

                <h3>Give Them Love</h3>

                <p>
                    Provide a caring environment and a loving
                    forever home for an animal in need.
                </p>

            </div>

            <div class="service-card">

                <div class="service-icon">🏡</div>

                <h3>Safe Adoption</h3>

                <p>
                    Submit your adoption request and follow
                    its progress through our system.
                </p>

            </div>

        </div>

    </section>


    <!-- HOW ADOPTION WORKS -->

    <section class="section">

        <h2 class="section-title">
            How Adoption Works
        </h2>

        <p class="section-description">
            Giving a pet a forever home is easy.
            Follow these simple steps to begin your adoption journey.
        </p>

        <div class="steps-container">

            <div class="step-card">

                <div class="step-number">1</div>

                <h3>Browse Pets</h3>

                <p>
                    Explore our available pets and choose
                    the one you would love to adopt.
                </p>

            </div>

            <div class="step-card">

                <div class="step-number">2</div>

                <h3>Apply for Adoption</h3>

                <p>
                    Complete the adoption application form
                    with your personal details.
                </p>

            </div>

            <div class="step-card">

                <div class="step-number">3</div>

                <h3>Wait for Approval</h3>

                <p>
                    Our team will review your request and
                    update its adoption status.
                </p>

            </div>

            <div class="step-card">

                <div class="step-number">4</div>

                <h3>Welcome Home</h3>

                <p>
                    Once approved, get ready to welcome
                    your new best friend home.
                </p>

            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="cta">

        <h2>
            Ready to Find Your New Best Friend?
        </h2>

        <p>
            A little love can change an animal's entire life.
            Start your adoption journey today!
        </p>

        <a href="available_pets.php" class="btn">
            Adopt a Pet
        </a>

    </section>


    <!-- FOOTER WITH WALKING ANIMALS -->

    <footer>

        <div class="footer-content">

            <p>
                &copy; <?php echo date("Y"); ?>
                SafeHome Pet Adoption. All Rights Reserved.
            </p>

            <p>
                Give Them a Home, Give Them Love. 🐾
            </p>

        </div>


        <!-- WALKING DOG -->

        <div class="walking-pet dog">

            <svg class="animal-svg" viewBox="0 0 180 110">

                <!-- Tail -->

                <path d="M43 43 Q15 15 24 8"
                      stroke="#b87942"
                      stroke-width="9"
                      fill="none"
                      stroke-linecap="round"/>

                <!-- Legs -->

                <g class="leg leg-1">
                    <path d="M55 58 L52 91 L46 94"
                          stroke="#9b6038"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <g class="leg leg-2">
                    <path d="M78 58 L76 91 L70 94"
                          stroke="#b87942"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <g class="leg leg-3">
                    <path d="M108 58 L106 91 L100 94"
                          stroke="#9b6038"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <g class="leg leg-4">
                    <path d="M130 58 L132 91 L138 94"
                          stroke="#b87942"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <!-- Body -->

                <ellipse cx="88" cy="48" rx="48" ry="23"
                         fill="#c58b52"/>

                <!-- Head -->

                <circle cx="137" cy="34" r="23"
                        fill="#d9a16b"/>

                <!-- Ear -->

                <ellipse cx="126" cy="17" rx="8" ry="15"
                         fill="#75452d"/>

                <!-- Muzzle -->

                <ellipse cx="156" cy="43" rx="14" ry="10"
                         fill="#f0d0aa"/>

                <!-- Nose -->

                <circle cx="168" cy="40" r="4"
                        fill="#292929"/>

                <!-- Eye -->

                <circle cx="145" cy="29" r="3"
                        fill="#222222"/>

            </svg>

        </div>


        <!-- WALKING CAT -->

        <div class="walking-pet cat">

            <svg class="animal-svg" viewBox="0 0 180 110">

                <!-- Tail -->

                <path d="M43 43 C20 30 10 5 28 5 C42 5 43 20 32 25"
                      stroke="#d99048"
                      stroke-width="8"
                      fill="none"
                      stroke-linecap="round"/>

                <!-- Back Legs -->

                <g class="leg leg-1">
                    <path d="M55 57 L52 91 L46 94"
                          stroke="#e9b77d"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <g class="leg leg-2">
                    <path d="M78 57 L76 91 L70 94"
                          stroke="#f4d5ad"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <!-- Front Legs -->

                <g class="leg leg-3">
                    <path d="M108 57 L106 91 L100 94"
                          stroke="#e9b77d"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <g class="leg leg-4">
                    <path d="M130 57 L132 91 L138 94"
                          stroke="#f4d5ad"
                          stroke-width="10"
                          fill="none"
                          stroke-linecap="round"/>
                </g>

                <!-- Body -->

                <ellipse cx="87" cy="48" rx="49" ry="23"
                         fill="#f2c58e"/>

                <!-- Back colour patch -->

                <ellipse cx="91" cy="33" rx="22" ry="9"
                         fill="#d99048"/>

                <!-- Head -->

                <circle cx="137" cy="35" r="24"
                        fill="#f2c58e"/>

                <!-- Left Ear -->

                <path d="M119 22 L116 2 L136 16 Z"
                      fill="#d99048"/>

                <path d="M123 17 L121 8 L132 16 Z"
                      fill="#f5a5a9"/>

                <!-- Right Ear -->

                <path d="M139 15 L157 1 L157 25 Z"
                      fill="#d99048"/>

                <path d="M145 15 L153 8 L152 20 Z"
                      fill="#f5a5a9"/>

                <!-- Face Patch -->

                <ellipse cx="151" cy="36" rx="10" ry="13"
                         fill="#fff0d9"/>

                <!-- Eyes -->

                <ellipse cx="129" cy="31" rx="3" ry="4"
                         fill="#392a24"/>

                <ellipse cx="148" cy="31" rx="3" ry="4"
                         fill="#392a24"/>

                <!-- Nose -->

                <path d="M137 39 Q142 35 145 39 Q141 45 137 39"
                      fill="#e8899a"/>

                <!-- Mouth -->

                <path d="M141 44 Q137 49 133 44"
                      stroke="#80534a"
                      stroke-width="1.5"
                      fill="none"
                      stroke-linecap="round"/>

                <!-- Whiskers -->

                <path d="M126 41 L112 38 M126 45 L113 47
                         M151 41 L164 38 M151 45 L164 47"
                      stroke="#80534a"
                      stroke-width="1.3"
                      fill="none"
                      stroke-linecap="round"/>

            </svg>

        </div>

    </footer>

</body>
</html>

