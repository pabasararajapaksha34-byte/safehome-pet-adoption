<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome - Pet Adoption</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f6f2;
            text-align: center;
        }

        header {
            background: #245c46;
            color: white;
            padding: 35px;
        }

        header h1 {
            font-size: 42px;
            margin: 10px;
        }

        .welcome {
            margin-top: 60px;
        }

        .welcome h2 {
            color: #245c46;
            font-size: 30px;
        }

        .welcome p {
            color: #666;
            font-size: 17px;
        }

        .options {
            display: flex;
            justify-content: center;
            gap: 35px;
            flex-wrap: wrap;
            margin: 45px auto;
        }

        .card {
            background: white;
            width: 280px;
            padding: 35px 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card h2 {
            color: #245c46;
        }

        .card p {
            color: #666;
        }

        .card a {
            display: inline-block;
            background: #245c46;
            color: white;
            padding: 13px 30px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 15px;
        }

        .card a:hover {
            background: #173d2e;
        }

        footer {
            margin-top: 70px;
            background: #245c46;
            color: white;
            padding: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>SafeHome 🐾</h1>
    <p>Give Every Pet a Loving Home</p>
</header>

<section class="welcome">

    <h2>Welcome to SafeHome!</h2>

    <p>
        Find your perfect companion or help manage our pet adoption system.
    </p>

</section>

<div class="options">

    <div class="card">

        <h2>🛠️ Admin View</h2>

        <p>
            Manage pets, add new pets, update details
            and manage pet information.
        </p>

        <a href="pet_dashboard.php">Enter as Admin</a>

    </div>

    <div class="card">

        <h2>🐶 Customer View</h2>

        <p>
            Explore lovely pets, view their details
            and find your new best friend.
        </p>

        <a href="customer_pets.php">Explore Pets</a>

    </div>

</div>

<footer>
    <p>©️ 2026 SafeHome Pet Adoption System</p>
</footer>

</body>
</html>