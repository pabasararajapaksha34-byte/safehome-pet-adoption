
<?php
session_start();
require_once "config/database.php";

// Check admin access
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: admin-login.php");
    exit();
}

// Get logged-in admin details
$userId = (int) $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email, phone, address, city, created_at
     FROM users
     WHERE user_id = ? AND role = 'admin'"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();
$admin = $result->fetch_assoc();

$stmt->close();

if (!$admin) {
    session_destroy();
    header("Location: admin-login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Profile - SafeHome</title>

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
            background: #f5f9f7;
            color: #333;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Navigation */

        nav {
            width: 100%;
            background: #176b50;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            font-size: clamp(21px, 3vw, 26px);
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Main Section */

        .main {
            width: 100%;
            max-width: 1000px;
            flex: 1;
            padding: 40px 25px;
            margin: 0 auto;
        }

        /* Back Button */

        .back-btn {
            display: inline-block;
            background: #e3f3eb;
            color: #176b50;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 25px;
            font-size: 14px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #d3ebdf;
        }

        /* Profile Card */

        .profile-card {
            width: 100%;
            min-width: 0;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000010;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-icon {
            width: 85px;
            height: 85px;
            background: #e3f3eb;
            color: #176b50;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 38px;
            margin: 0 auto 15px;
        }

        .profile-header h1 {
            color: #176b50;
            font-size: clamp(23px, 3vw, 28px);
            margin-bottom: 8px;
        }

        .profile-header p {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Profile Details */

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .detail-box {
            min-width: 0;
            background: #f8fcf9;
            border: 1px solid #e3f3eb;
            padding: 18px;
            border-radius: 8px;
        }

        .detail-box label {
            display: block;
            color: #777;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .detail-box p {
            color: #333;
            font-size: 15px;
            font-weight: bold;
            line-height: 1.6;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        /* Action Buttons */

        .actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            text-align: center;
            transition: 0.3s;
        }

        .edit-btn {
            background: #176b50;
            color: white;
        }

        .password-btn {
            background: #e3f3eb;
            color: #176b50;
        }

        .btn:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        /* Footer */

        footer {
            width: 100%;
            background: #176b50;
            color: white;
            text-align: center;
            padding: 22px 15px;
            margin-top: auto;
        }

        footer p {
            font-size: 14px;
            line-height: 1.6;
        }

        /* Tablet */

        @media (max-width: 768px) {

            nav {
                padding: 20px 5%;
            }

            .main {
                padding: 35px 20px;
            }

            .profile-card {
                padding: 30px;
            }

            .details {
                gap: 15px;
            }

        }

        /* Mobile */

        @media (max-width: 600px) {

            nav {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 12px;
                padding: 18px 15px;
            }

            nav h2 {
                font-size: 23px;
            }

            .main {
                padding: 25px 15px;
            }

            .back-btn {
                margin-bottom: 20px;
            }

            .profile-card {
                padding: 25px 20px;
            }

            .profile-header {
                margin-bottom: 25px;
            }

            .profile-icon {
                width: 75px;
                height: 75px;
                font-size: 34px;
            }

            .details {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .detail-box {
                padding: 16px;
            }

            .actions {
                flex-direction: column;
                gap: 12px;
                margin-top: 25px;
            }

            .btn {
                width: 100%;
                padding: 13px 15px;
            }

        }

        /* Small Mobile */

        @media (max-width: 380px) {

            .main {
                padding: 20px 12px;
            }

            .profile-card {
                padding: 22px 15px;
            }

            .profile-header h1 {
                font-size: 22px;
            }

            .profile-header p {
                font-size: 13px;
            }

            .detail-box p {
                font-size: 14px;
            }

            footer p {
                font-size: 12px;
            }

        }

        /* Reduced Motion */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }

        }

    </style>

</head>

<body>

<!-- Navigation -->

<nav>

    <h2>SafeHome 🐾</h2>

    <a href="admin-dashboard.php">Admin Dashboard</a>

</nav>

<!-- Main Section -->

<div class="main">

    <a href="admin-dashboard.php" class="back-btn">
        &larr; Back to Dashboard
    </a>

    <div class="profile-card">

        <div class="profile-header">

            <div class="profile-icon">🛡️</div>

            <h1>Admin Profile</h1>

            <p>Manage your administrator account information.</p>

        </div>

        <!-- Admin Details -->

        <div class="details">

            <div class="detail-box">
                <label>Full Name</label>
                <p><?php echo htmlspecialchars($admin["full_name"] ?? ""); ?></p>
            </div>

            <div class="detail-box">
                <label>Email Address</label>
                <p><?php echo htmlspecialchars($admin["email"] ?? ""); ?></p>
            </div>

            <div class="detail-box">
                <label>Phone Number</label>
                <p><?php echo htmlspecialchars($admin["phone"] ?? "Not provided"); ?></p>
            </div>

            <div class="detail-box">
                <label>City</label>
                <p><?php echo htmlspecialchars($admin["city"] ?? "Not provided"); ?></p>
            </div>

            <div class="detail-box">
                <label>Address</label>
                <p><?php echo htmlspecialchars($admin["address"] ?? "Not provided"); ?></p>
            </div>

            <div class="detail-box">
                <label>Account Type</label>
                <p>Administrator</p>
            </div>

            <div class="detail-box">
                <label>Account Created</label>
                <p><?php echo htmlspecialchars($admin["created_at"] ?? ""); ?></p>
            </div>

        </div>

        <!-- Action Buttons -->

        <div class="actions">

            <a href="admin-edit-profile.php" class="btn edit-btn">
                Edit Profile
            </a>

            <a href="admin-change-password.php" class="btn password-btn">
                Change Password
            </a>

        </div>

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

<?php
$conn->close();
?>
