
<?php
require_once "config/database.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Prevent creating another first admin
    $check = $conn->query(
        "SELECT user_id FROM users WHERE role = 'admin' LIMIT 1"
    );

    if ($check && $check->num_rows > 0) {

        $message = "An admin account already exists!";
        $messageType = "error";

    } else {

        $name = trim($_POST["full_name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";

        if (
            $name === "" ||
            strlen($name) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 100 ||
            strlen($password) < 8
        ) {

            $message = "Please enter valid details. Password needs 8 characters.";
            $messageType = "error";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $role = "admin";

            $stmt = $conn->prepare(
                "INSERT INTO users
                (full_name, email, phone, password, role)
                VALUES (?, ?, ?, ?, ?)"
            );

            if ($stmt) {

                $stmt->bind_param(
                    "sssss",
                    $name,
                    $email,
                    $phone,
                    $hashedPassword,
                    $role
                );

                if ($stmt->execute()) {

                    $message = "First admin account created successfully!";
                    $messageType = "success";

                } else {

                    $message = "Unable to create admin account.";
                    $messageType = "error";

                }

                $stmt->close();

            } else {

                $message = "Unable to create admin account.";
                $messageType = "error";

            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create First Admin - SafeHome</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f9f7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
        }

        /* Navigation */

        nav {
            background: #176b50;
            padding: 20px 8%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px #00000015;
        }

        nav h2 {
            font-size: 26px;
        }

        nav span {
            font-size: 14px;
        }

        /* Main Section */

        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        /* Form Card */

        .form-card {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 5px 25px #00000012;
            border: 1px solid #e5eee9;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header .icon {
            font-size: 55px;
            margin-bottom: 12px;
        }

        .form-header h1 {
            color: #176b50;
            font-size: 26px;
            margin-bottom: 12px;
        }

        .form-header p {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Form Fields */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d5e3da;
            border-radius: 7px;
            outline: none;
            font-size: 15px;
            background: #fbfdfc;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #176b50;
            box-shadow: 0 0 0 3px #176b5015;
        }

        /* Message */

        .message {
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 14px;
            text-align: center;
            line-height: 1.5;
        }

        .success {
            background: #e3f3eb;
            color: #176b50;
        }

        .error {
            background: #fdebea;
            color: #c0392b;
        }

        /* Create Button */

        .create-btn {
            width: 100%;
            padding: 15px;
            background: #176b50;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .create-btn:hover {
            background: #10543e;
            transform: translateY(-2px);
        }

        /* Back Button */

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 23px;
            color: #176b50;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .back-btn:hover {
            color: #10543e;
        }

        /* Footer */

        footer {
            background: #176b50;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: auto;
        }

        footer p {
            font-size: 14px;
        }

        /* Responsive */

        @media(max-width: 500px) {

            nav {
                padding: 18px 20px;
            }

            nav h2 {
                font-size: 22px;
            }

            .form-card {
                padding: 30px 22px;
            }

            .form-header h1 {
                font-size: 23px;
            }

        }

    </style>

</head>

<body>

<!-- Navigation -->

<nav>

    <h2>SafeHome 🐾</h2>

    <span>Initial Admin Setup</span>

</nav>


<!-- Main Section -->

<div class="main">

    <div class="form-card">

        <!-- Header -->

        <div class="form-header">

            <div class="icon">🛡️</div>

            <h1>Create First Admin</h1>

            <p>
                Set up your first SafeHome administrator
                account to manage the system.
            </p>

        </div>


        <!-- Message -->

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <!-- Form -->

        <form method="POST">

            <!-- Full Name -->

            <div class="form-group">

                <label for="full_name">Full Name</label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your full name"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($_POST["full_name"] ?? ""); ?>"
                    required
                >

            </div>


            <!-- Email -->

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                    required
                >

            </div>


            <!-- Phone -->

            <div class="form-group">

                <label for="phone">Phone Number</label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    placeholder="Enter phone number"
                    maxlength="15"
                    value="<?php echo htmlspecialchars($_POST["phone"] ?? ""); ?>"
                    required
                >

            </div>


            <!-- Password -->

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimum 8 characters"
                    minlength="8"
                    required
                >

            </div>


            <!-- Submit -->

            <button type="submit" class="create-btn">
                + Create First Admin
            </button>

        </form>


        <!-- Back -->

        <a href="javascript:history.back()" class="back-btn">
            ← Go Back
        </a>

    </div>

</div>


<!-- Footer -->

<footer>

    <p>
        &copy; <?php echo date("Y"); ?>
        SafeHome | Protecting Every Paw 🐾
    </p>

</footer>

</body>
</html>
