
<!DOCTYPE html>
<html lang="en">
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
        }

        nav h2 {
            font-size: 27px;
            font-weight: bold;
        }

        nav div {
            display: flex;
            gap: 30px;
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

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(135deg, #e3f3eb, #d3ebdf);
        }

        .hero h1 {
            font-size: 46px;
            color: #176b50;
            margin-bottom: 22px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            color: #555;
            margin-bottom: 32px;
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

        /* Modules Section */
        .modules {
            padding: 70px 8%;
            text-align: center;
        }

        .modules h2 {
            color: #176b50;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .modules .subtitle {
            color: #777;
            margin-bottom: 45px;
            font-size: 16px;
        }

        .container {
            display: flex;
            justify-content: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        /* Module Cards */
        .card {
            background: white;
            padding: 38px 25px;
            width: 290px;
            border-radius: 14px;
            box-shadow: 0 4px 18px #00000012;
            transition: 0.3s;
            border: 1px solid #e5eee9;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px #00000020;
        }

        .card .icon {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .card h3 {
            color: #176b50;
            font-size: 21px;
            margin-bottom: 16px;
        }

        .card p {
            line-height: 1.7;
            color: #666;
            font-size: 15px;
            margin-bottom: 25px;
        }

        .card a {
            display: inline-block;
            background: #176b50;
            color: white;
            padding: 12px 27px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }

        .card a:hover {
            background: #10543e;
        }

        /* Footer */
        footer {
            background: #176b50;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 20px;
        }

        footer p {
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 18px;
                padding: 20px;
            }

            nav div {
                gap: 18px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding: 70px 20px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .modules {
                padding: 50px 15px;
            }

            .modules h2 {
                font-size: 27px;
            }

            .card {
                width: 100%;
                max-width: 350px;
            }
        }
    </style>
</head>

<body>

<!-- Navigation -->
<nav>
    <h2>SafeHome 🐾</h2>

    <div>
        <a href="index.php">Home</a>
        <a href="#modules">Modules</a>
        <a href="Member-1-User-Management/admin-login.php">
            Admin Login
        </a>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">

    <h1>Give Every Pet a Safe Home</h1>

    <p>
        Protecting street animals and creating a better
        future for every cat and dog.<br>
        Together, we can make a difference.
    </p>

    <a href="#modules">Explore Our Services</a>

</section>

<!-- Modules Section -->
<section class="modules" id="modules">

    <h2>Our System Modules</h2>

    <p class="subtitle">
        Explore our services and help us create a safer home for every pet.
    </p>

    <div class="container">

        <!-- User Management -->
        <div class="card">

            <div class="icon">👤</div>

            <h3>User Management</h3>

            <p>
                Register, login and manage user account information
                through our user management system.
            </p>

            <a href="Member-1-User-Management/">
                Explore
            </a>

        </div>

        <!-- Pet Management -->
        <div class="card">

            <div class="icon">🐶</div>

            <h3>Pet Management</h3>

            <p>
                Manage pet information and maintain animal
                records through our pet management system.
            </p>

            <a href="Member-2-Pet-Management/">
                Explore
            </a>

        </div>

        <!-- Adoption Management -->
        <div class="card">

            <div class="icon">❤️</div>

            <h3>Adoption Management</h3>

            <p>
                Help animals find loving homes and make
                the adoption process easier and safer.
            </p>

            <a href="Member-3-Adoption-Management/">
                Explore
            </a>

        </div>

    </div>

</section>

<!-- Footer -->
<footer>

    <p>
        &copy; <?php echo date("Y"); ?>
        SafeHome | Protecting Every Paw 🐾
    </p>

</footer>

</body>
</html>
