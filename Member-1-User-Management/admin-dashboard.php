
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

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

if (isset($_GET["message"])) {
    $messages = [
        "deleted" => "User deleted successfully!",
        "notfound" => "User not found or cannot be deleted.",
        "invalid" => "Invalid user ID.",
        "error" => "Something went wrong. Please try again."
    ];

    $message = $messages[$_GET["message"]] ?? "";
}

// Get user and admin counts
$countSql = "SELECT
    SUM(CASE WHEN role = 'user' THEN 1 ELSE 0 END) AS total_users,
    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) AS total_admins
    FROM users";

$countResult = $conn->query($countSql);

$totalUsers = 0;
$totalAdmins = 0;

if ($countResult) {
    $counts = $countResult->fetch_assoc();
    $totalUsers = $counts["total_users"] ?? 0;
    $totalAdmins = $counts["total_admins"] ?? 0;
}

// Get all accounts
$sql = "SELECT user_id, full_name, email, phone, role, created_at
        FROM users ORDER BY user_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to load accounts.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - SafeHome</title>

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
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px #00000015;
        }

        nav h2 {
            font-size: 26px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-right a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-right a:hover {
            text-decoration: underline;
        }

        /* Main Container */

        .main {
            padding: 35px 7%;
        }

        .back-btn {
            display: inline-block;
            background: #e3f3eb;
            color: #176b50;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 25px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .back-btn:hover {
            background: #cce9d9;
        }

        /* Dashboard Header */

        .dashboard-header {
            background: linear-gradient(135deg, #176b50, #238b67);
            color: white;
            padding: 35px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px #176b5020;
        }

        .dashboard-header h1 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .dashboard-header p {
            font-size: 15px;
            line-height: 1.6;
        }

        /* Statistics Cards */

        .stats {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        .stat-card {
            flex: 1;
            min-width: 220px;
            background: white;
            padding: 27px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000010;
            border-left: 5px solid #176b50;
        }

        .stat-card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .stat-card h2 {
            color: #176b50;
            font-size: 32px;
        }

        .stat-icon {
            font-size: 27px;
            margin-bottom: 12px;
        }

        /* Dashboard Sections */

        .dashboard-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000010;
            margin-bottom: 20px;
            overflow: hidden;
        }

        /* Section Toggle Button */

        .section-toggle {
            width: 100%;
            background: white;
            border: none;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: left;
            cursor: pointer;
            transition: 0.3s;
        }

        .section-toggle:hover {
            background: #f3faf6;
        }

        .section-toggle h2 {
            color: #176b50;
            font-size: 23px;
        }

        .section-description {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-top: 8px;
        }

        .toggle-icon {
            font-size: 22px;
            color: #176b50;
            transition: transform 0.3s;
            margin-left: 15px;
        }

        .section-toggle[aria-expanded="true"] .toggle-icon {
            transform: rotate(180deg);
        }

        /* Section Content */

        .section-content {
            display: none;
            padding: 0 25px 25px;
            border-top: 1px solid #e8f0eb;
        }

        .section-content.active {
            display: block;
        }

        .create-btn {
            display: inline-block;
            background: #176b50;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
            margin-bottom: 20px;
        }

        .create-btn:hover {
            background: #10543e;
        }

        /* Message */

        .message {
            background: #e3f3eb;
            color: #176b50;
            padding: 15px 20px;
            border-radius: 7px;
            margin-bottom: 25px;
            font-weight: bold;
        }

        /* Table */

        .table-container {
            background: white;
            border-radius: 8px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #e3f3eb;
            color: #176b50;
            padding: 16px 13px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 15px 13px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fcf9;
        }

        /* Role Badges */

        .role {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .user-role {
            background: #e3f3eb;
            color: #176b50;
        }

        .admin-role {
            background: #fff0d9;
            color: #a56808;
        }

        /* Delete Button */

        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .admin-text {
            color: #a56808;
            font-weight: bold;
        }

        /* Future Sections */

        .coming-soon {
            background: #f8fcf9;
            border: 1px dashed #b8d6c5;
            border-radius: 9px;
            padding: 35px 20px;
            text-align: center;
        }

        .coming-soon .icon {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .coming-soon h3 {
            color: #176b50;
            font-size: 19px;
            margin-bottom: 10px;
        }

        .coming-soon p {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
        }

        /* Logout */

        .logout-btn {
            display: inline-block;
            background: #176b50;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 6px;
            margin-top: 15px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #10543e;
        }

        /* Footer */

        footer {
            background: #176b50;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: 40px;
        }

        /* Responsive */

        @media(max-width: 600px) {

            nav {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .nav-right {
                flex-wrap: wrap;
                justify-content: center;
            }

            .main {
                padding: 25px 15px;
            }

            .dashboard-header {
                padding: 25px 20px;
            }

            .dashboard-header h1 {
                font-size: 24px;
            }

            .stats {
                flex-direction: column;
            }

            .stat-card {
                width: 100%;
            }

            .section-toggle {
                padding: 20px;
            }

            .section-toggle h2 {
                font-size: 19px;
            }

            .section-content {
                padding: 0 20px 20px;
            }

            .table-container {
                padding: 5px;
            }

        }

    </style>

</head>

<body>

<!-- Navigation -->

<nav>

    <h2>SafeHome 🐾</h2>

    <div class="nav-right">
        <span>Admin Panel</span>
        <a href="../index.php">Home</a>
        <a href="admin-profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </div>

</nav>


<div class="main">

    <!-- Back Button -->

    <button type="button" class="back-btn"
        onclick="history.back()">
        ← Back
    </button>


    <!-- Dashboard Header -->

    <div class="dashboard-header">

        <h1>Admin Dashboard</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["full_name"] ?? "Admin"); ?>!
        </p>

        <p>
            Manage users, monitor pets and oversee adoption activities
            in the SafeHome system.
        </p>

    </div>


    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">

            <div class="stat-icon">👥</div>

            <h3>Total Users</h3>

            <h2><?php echo (int)$totalUsers; ?></h2>

        </div>

        <div class="stat-card">

            <div class="stat-icon">🛡️</div>

            <h3>Total Admins</h3>

            <h2><?php echo (int)$totalAdmins; ?></h2>

        </div>

    </div>


    <!-- Message -->

    <?php if ($message !== ""): ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>


    <!-- SECTION 1: USER MANAGEMENT -->

    <section class="dashboard-section" id="user-management">

        <button
            type="button"
            class="section-toggle"
            aria-expanded="false"
            aria-controls="user-content"
            onclick="toggleSection('user-content', this)">

            <div>

                <h2>01. User Management</h2>

                <p class="section-description">
                    View and manage registered users and administrator accounts.
                </p>

            </div>

            <span class="toggle-icon">⌄</span>

        </button>


        <div class="section-content" id="user-content">

            <a href="create-admin.php" class="create-btn">
                + Create New Admin
            </a>

            <!-- User Accounts Table -->

            <div class="table-container">

                <table>

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>


                    <?php if ($result->num_rows > 0): ?>

                        <?php while ($user = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?php echo (int)$user["user_id"]; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($user["full_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($user["email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($user["phone"]); ?>
                                </td>

                                <td>

                                    <?php if ($user["role"] === "user"): ?>

                                        <span class="role user-role">
                                            User
                                        </span>

                                    <?php else: ?>

                                        <span class="role admin-role">
                                            Admin
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($user["created_at"]); ?>
                                </td>

                                <td>

                                    <?php if ($user["role"] === "user"): ?>

                                        <form method="POST"
                                            action="admin-delete-user.php"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">

                                            <input type="hidden"
                                                name="csrf_token"
                                                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                            <input type="hidden"
                                                name="user_id"
                                                value="<?php echo (int)$user["user_id"]; ?>">

                                            <button type="submit" class="delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span class="admin-text">
                                            Admin Account
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" style="text-align:center; padding:30px;">
                                No registered accounts found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </table>

            </div>

        </div>

    </section>


    <!-- SECTION 2: PET MANAGEMENT -->

    <section class="dashboard-section" id="pet-management">

        <button
            type="button"
            class="section-toggle"
            aria-expanded="false"
            aria-controls="pet-content"
            onclick="toggleSection('pet-content', this)">

            <div>

                <h2>02. Pet Management</h2>

                <p class="section-description">
                    View and manage pet information registered in SafeHome.
                </p>

            </div>

            <span class="toggle-icon">⌄</span>

        </button>


        <div class="section-content" id="pet-content">

            <div class="coming-soon">

                <div class="icon">🐾</div>

                <h3>Pet Management</h3>

                <p>
                    Pet details will be displayed here after integrating
                    Member 2's Pet Management module.
                </p>

            </div>

        </div>

    </section>


    <!-- SECTION 3: ADOPTION MANAGEMENT -->

    <section class="dashboard-section" id="adoption-management">

        <button
            type="button"
            class="section-toggle"
            aria-expanded="false"
            aria-controls="adoption-content"
            onclick="toggleSection('adoption-content', this)">

            <div>

                <h2>03. Adoption Management</h2>

                <p class="section-description">
                    View and manage pet adoption records and requests.
                </p>

            </div>

            <span class="toggle-icon">⌄</span>

        </button>


        <div class="section-content" id="adoption-content">

            <div class="coming-soon">

                <div class="icon">❤️</div>

                <h3>Adoption Management</h3>

                <p>
                    Adoption details will be displayed here after integrating
                    Member 3's Adoption Management module.
                </p>

            </div>

        </div>

    </section>


    <!-- Logout -->

    <a href="logout.php" class="logout-btn">
        Logout →
    </a>

</div>


<!-- Footer -->

<footer>

    <p>
        &copy; <?php echo date("Y"); ?>
        SafeHome | Protecting Every Paw 🐾
    </p>

</footer>


<!-- Accordion JavaScript -->

<script>

function toggleSection(sectionId, button) {

    const selectedContent = document.getElementById(sectionId);

    const allContents = document.querySelectorAll(".section-content");

    const allButtons = document.querySelectorAll(".section-toggle");

    // Check whether selected section is already open
    const isAlreadyOpen = selectedContent.classList.contains("active");

    // Close all sections
    allContents.forEach(function(content) {
        content.classList.remove("active");
    });

    // Reset all buttons
    allButtons.forEach(function(btn) {
        btn.setAttribute("aria-expanded", "false");
    });

    // Open selected section if it was previously closed
    if (!isAlreadyOpen) {

        selectedContent.classList.add("active");

        button.setAttribute("aria-expanded", "true");

    }

}

</script>


</body>
</html>

<?php
$result->free();
$conn->close();
?>
