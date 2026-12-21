
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome - User Management</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #e3f3eb;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        header {
            background: #176b50;
            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
        }

        header h2 {
            font-size: 27px;
        }

        nav {
            display: flex;
            align-items: center;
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

        /* Welcome Section */
        .welcome {
            background: #d2ebdd;
            text-align: center;
            padding: 75px 20px;
        }

        .welcome h1 {
            color: #176b50;
            font-size: 38px;
            margin-bottom: 18px;
        }

        .welcome p {
            color: #444;
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 8px;
        }

        .buttons {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .buttons a {
            display: inline-block;
            background: #176b50;
            color: white;
            text-decoration: none;
            padding: 13px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .buttons a:hover {
            background: #10533e;
            transform: translateY(-2px);
        }

        /* Features Section */
        .features {
            padding: 55px 7%;
            text-align: center;
            flex: 1;
        }

        .features h2 {
            color: #176b50;
            font-size: 29px;
            margin-bottom: 35px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 35px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 9px 24px rgba(0, 0, 0, 0.12);
        }

        .card h3 {
            color: #176b50;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .card p {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .card a {
            display: inline-block;
            background: #176b50;
            color: white;
            text-decoration: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        .card a:hover {
            background: #10533e;
        }

        /* Footer */
        footer {
            background: #176b50;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: auto;
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                text-align: center;
            }

            nav {
                justify-content: center;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .welcome h1 {
                font-size: 32px;
            }
        }

        @media (max-width: 550px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 55px 18px;
            }

            .welcome h1 {
                font-size: 28px;
            }

            .welcome p {
                font-size: 15px;
            }

            nav {
                gap: 5px;
            }

            nav a {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>SafeHome 🐾</h2>

        <nav>
            <a href="../index.php">Main Home</a>
            <a href="index.php">User Management</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <section class="welcome">

        <h1>User Management</h1>

        <p>Welcome to SafeHome User Management System.</p>

        <p>
            Manage your account and become a part of protecting animals.
        </p>

        <div class="buttons">
            <a href="login.php">Login</a>
            <a href="register.php">Create Account</a>
        </div>

    </section>

    <section class="features">

        <h2>User Services</h2>

        <div class="cards">

            <div class="card">
                <h3>Login</h3>

                <p>
                    Access your SafeHome account.
                </p>

                <a href="login.php">Login Now</a>
            </div>

            <div class="card">
                <h3>Register</h3>

                <p>
                    Create a new SafeHome account.
                </p>

                <a href="register.php">Register Now</a>
            </div>

            <div class="card">
                <h3>My Profile</h3>

                <p>
                    View and update your account details.
                </p>

                <a href="profile.php">View Profile</a>
            </div>

        </div>

    </section>

    <footer>
        <p>© 2026 SafeHome | User Management Module</p>
    </footer>

</body>
</html>
