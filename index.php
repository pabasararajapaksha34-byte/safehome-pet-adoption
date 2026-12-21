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

        nav {
            background: #176b50;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        nav h2 { font-size: 26px; }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .hero {
            text-align: center;
            padding: 85px 20px;
            background: #e3f3eb;
        }

        .hero h1 {
            font-size: 42px;
            color: #176b50;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .hero a, .card a {
            display: inline-block;
            background: #176b50;
            color: white;
            padding: 13px 25px;
            text-decoration: none;
            border-radius: 6px;
        }

        .modules {
            padding: 55px 8%;
            text-align: center;
        }

        .modules h2 {
            color: #176b50;
            margin-bottom: 35px;
        }

        .container {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 30px 20px;
            width: 280px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000015;
        }

        .card h3 {
            color: #176b50;
            margin-bottom: 15px;
        }

        .card p {
            line-height: 1.6;
            margin-bottom: 20px;
        }

        footer {
            background: #176b50;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<nav>
    <h2>SafeHome 🐾</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="#modules">Modules</a>
    </div>
</nav>

<section class="hero">
    <h1>Give Every Pet a Safe Home</h1>
    <p>
        Protecting street animals and creating a better
        future for every cat and dog.<br>
        Together, we can make a difference.
    </p>
    <a href="#modules">Explore Our Services</a>
</section>

<section class="modules" id="modules">
    <h2>Our System Modules</h2>

    <div class="container">

        <div class="card">
            <h3>User Management</h3>
            <p>Register, login and manage user account information.</p>
            <a href="Member-1-User-Management/">Explore</a>
        </div>

        <div class="card">
            <h3>Pet Management</h3>
            <p>Manage pet information and maintain animal records.</p>
            <a href="Member-2-Pet-Management/">Explore</a>
        </div>

        <div class="card">
            <h3>Adoption Management</h3>
            <p>Help animals find loving homes through adoption.</p>
            <a href="Member-3-Adoption-Management/">Explore</a>
        </div>

    </div>
</section>

<footer>
    <p>©️ 2026 SafeHome | Protecting Every Paw 🐾</p>
</footer>

</body>
</html>