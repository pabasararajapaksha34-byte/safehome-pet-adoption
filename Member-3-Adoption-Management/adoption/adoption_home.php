```php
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

        body {
            background: #eaf5ee;
            color: #234b38;
            overflow-x: hidden;
        }

        nav {
            background: #176b4a;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav ul a {
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        nav ul a:hover {
            color: #b9efd0;
        }

        .hero {
            padding: 75px 7%;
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
            font-size: 45px;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #176b4a;
        }

        .hero-content p {
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 28px;
            color: #536b5d;
        }

        .hero-image {
            flex: 1;
            min-width: 280px;
            text-align: center;
        }

        .animals {
            font-size: 130px;
            background: #d3eadb;
            border-radius: 30px;
            padding: 45px 20px;
        }

        .btn {
            display: inline-block;
            background: #176b4a;
            color: white;
            padding: 14px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin: 5px 8px 5px 0;
            transition: 0.3s;
        }

        .btn:hover {
            background: #104d35;
            transform: translateY(-2px);
        }

        .btn-light {
            background: white;
            color: #176b4a;
            border: 1px solid #176b4a;
        }

        .btn-light:hover {
            background: #d3eadb;
        }

        .section {
            padding: 55px 7%;
            text-align: center;
        }

        .section h2 {
            font-size: 32px;
            color: #176b4a;
            margin-bottom: 15px;
        }

        .section-description {
            color: #617568;
            margin-bottom: 35px;
        }

        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .service-card {
            background: white;
            padding: 30px 22px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.06);
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-6px);
        }

        .service-card .emoji {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .service-card h3 {
            color: #176b4a;
            margin-bottom: 12px;
        }

        .service-card p {
            color: #65766b;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-top: 35px;
        }

        .step {
            background: white;
            padding: 25px;
            border-radius: 15px;
        }

        .step-number {
            background: #176b4a;
            color: white;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 15px;
            font-weight: bold;
        }

        .step h3 {
            margin-bottom: 10px;
            color: #176b4a;
        }

        .step p {
            color: #65766b;
            line-height: 1.5;
        }

        .cta {
            background: #d3eadb;
            margin: 40px 7%;
            padding: 45px 25px;
            text-align: center;
            border-radius: 18px;
        }

        .cta h2 {
            color: #176b4a;
            margin-bottom: 15px;
        }

        .cta p {
            color: #536b5d;
            margin-bottom: 20px;
        }

        footer {
            background: #176b4a;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: 40px;
        }

        /* Walking Pet Animation */

        .walking-pet {
            position: fixed;
            bottom: 12px;
            left: -100px;
            z-index: 999;
            pointer-events: none;
            animation: walkAcross 15s linear infinite;
        }

        .pet-emoji {
            font-size: 55px;
            display: inline-block;
            animation: petBounce 0.5s ease-in-out infinite alternate;
        }

        @keyframes walkAcross {
            0% {
                left: -100px;
            }

            100% {
                left: 100%;
            }
        }

        @keyframes petBounce {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-8px);
            }
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
            }

            nav ul {
                justify-content: center;
                gap: 15px;
            }

            .hero-content h1 {
                font-size: 35px;
            }

            .hero {
                padding-top: 45px;
            }

            .animals {
                font-size: 90px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .walking-pet,
            .pet-emoji {
                animation: none;
            }

            .walking-pet {
                left: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav>
        <a href="adoption_home.php" class="logo">SafeHome 🐾</a>

        <ul>
            <li><a href="adoption_home.php">Home</a></li>
            <li><a href="available_pets.php">Available Pets</a></li>
            <li><a href="my_requests.php">My Requests</a></li>

            <?php if ($isLoggedIn): ?>
                <li><a href="my_requests.php">My Account</a></li>
            <?php else: ?>
                <li><a href="../../login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">
            <h1>Give Them a Home, Give Them Love.</h1>

            <p>
                Every pet deserves a loving family and a safe home.
                Explore our adorable pets and find your perfect companion.
                Start your adoption journey with SafeHome today!
            </p>

            <a href="available_pets.php" class="btn">
                Explore Pets
            </a>

            <a href="my_requests.php" class="btn btn-light">
                My Requests
            </a>
        </div>

        <div class="hero-image">
            <div class="animals">🐶 🐱 🐾</div>
        </div>

    </section>

    <!-- Services Section -->
    <section class="section">

        <h2>Explore Our Services</h2>

        <p class="section-description">
            Everything you need to begin your pet adoption journey.
        </p>

        <div class="services">

            <div class="service-card">
                <div class="emoji">🐕</div>

                <h3>Available Pets</h3>

                <p>
                    Discover lovely pets waiting for a caring and
                    permanent home.
                </p>

                <a href="available_pets.php" class="btn">
                    View Pets
                </a>
            </div>

            <div class="service-card">
                <div class="emoji">📝</div>

                <h3>Adoption Application</h3>

                <p>
                    Found your favourite pet? Submit an adoption
                    application and start the process.
                </p>

                <a href="available_pets.php" class="btn">
                    Apply Now
                </a>
            </div>

            <div class="service-card">
                <div class="emoji">📋</div>

                <h3>My Requests</h3>

                <p>
                    Check your submitted adoption applications
                    and view their current status.
                </p>

                <a href="my_requests.php" class="btn">
                    View Requests
                </a>
            </div>

        </div>

    </section>

    <!-- How Adoption Works -->
    <section class="section">

        <h2>How Adoption Works</h2>

        <p class="section-description">
            Follow these simple steps to welcome a new friend.
        </p>

        <div class="steps">

            <div class="step">
                <div class="step-number">1</div>

                <h3>Explore Pets</h3>

                <p>
                    Browse through our available pets and
                    choose your favourite companion.
                </p>
            </div>

            <div class="step">
                <div class="step-number">2</div>

                <h3>Apply for Adoption</h3>

                <p>
                    Complete the adoption application form
                    with your details.
                </p>
            </div>

            <div class="step">
                <div class="step-number">3</div>

                <h3>Wait for Approval</h3>

                <p>
                    Our team will review your application
                    and update its status.
                </p>
            </div>

            <div class="step">
                <div class="step-number">4</div>

                <h3>Welcome Your Pet</h3>

                <p>
                    Once approved, get ready to welcome
                    your new family member.
                </p>
            </div>

        </div>

    </section>

    <!-- Call To Action -->
    <section class="cta">

        <h2>Your New Best Friend Is Waiting!</h2>

        <p>
            Give a loving pet the second chance and happy home
            they deserve.
        </p>

        <a href="available_pets.php" class="btn">
            Start Adoption
        </a>

    </section>

    <!-- Walking Pet Animation -->
    <div class="walking-pet">
        <span class="pet-emoji">🐕</span>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2026 SafeHome Pet Adoption System. All Rights Reserved.</p>
    </footer>

</body>
</html>
```
