
<?php
session_start();

// Check whether the user is logged in.
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome | User Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f8f5;
            color: #333;
        }

        header {
            background: #075b3b;
            color: white;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            font-size: 27px;
        }

        .header-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        header a {
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 5px;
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

        .welcome {
            text-align: center;
            padding: 65px 20px 35px;
        }

        .welcome h2 {
            color: #075b3b;
            font-size: 32px;
            margin-bottom: 15px;
        }

        .welcome p {
            color: #666;
            line-height: 1.7;
        }

        .modules {
            padding: 30px 8% 80px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .card {
            background: white;
            width: 320px;
            padding: 40px 25px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 4px 15px #00000012;
            border: 1px solid #e5eee9;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-7px);
        }

        .icon {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .card h3 {
            color: #075b3b;
            margin-bottom: 15px;
        }

        .card p {
            color: #666;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .card a {
            display: inline-block;
            background: #075b3b;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 5px;
        }

        .card a:hover {
            background: #06452e;
        }

        footer {
            background: #075b3b;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media(max-width: 600px) {
            header {
                justify-content: center;
                text-align: center;
            }

            .header-buttons {
                justify-content: center;
            }

            .welcome h2 {
                font-size: 26px;
            }

            .card {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>SafeHome 🐾</h1>

    <div class="header-buttons">
        <a href="profile.php" class="profile-btn">My Profile</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>

<section class="welcome">

    <h2>
        Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
    </h2>

    <p>
        Welcome to your SafeHome dashboard.
        Choose a module to continue.
    </p>

</section>

<section class="modules">

    <div class="card">

        <div class="icon">🐶</div>

        <h3>Pet Management</h3>

        <p>
            Explore pet information and manage
            animal records through our system.
        </p>

        <a href="../Member-2-Pet-Management/">
            Explore
        </a>

    </div>

    <div class="card">

        <div class="icon">❤️</div>

        <h3>Adoption Management</h3>

        <p>
            Explore available pets and help
            animals find their loving homes.
        </p>

        <a href="../Member-3-Adoption-Management/">
            Explore
        </a>

    </div>

</section>

<footer>
    <p>&copy; 2026 SafeHome | Protecting Every Paw 🐾</p>
</footer>

</body>
</html>
