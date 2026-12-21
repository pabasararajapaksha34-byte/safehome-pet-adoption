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
<html>
<head>
    <title>Admin Dashboard - SafeHome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>SafeHome Admin Dashboard</h1>

    <h3>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["full_name"]); ?>
    </h3>

    <p>Total Users: <?php echo $totalUsers; ?></p>
    <p>Total Admins: <?php echo $totalAdmins; ?></p>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="create-admin.php">Create New Admin</a>

    <h2>Registered Accounts</h2>

    <table border="1" cellpadding="10">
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
                    <td><?php echo (int)$user["user_id"]; ?></td>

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
                        <?php echo htmlspecialchars($user["role"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($user["created_at"]); ?>
                    </td>

                    <td>
                        <?php if ($user["role"] === "user"): ?>

                            <form method="POST" action="admin-delete-user.php"
                            onsubmit="return confirm('Are you sure you want to delete this user?');">

                                <input type="hidden" name="csrf_token"
                                value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                <input type="hidden" name="user_id"
                                value="<?php echo (int)$user["user_id"]; ?>">

                                <button type="submit">Delete</button>

                            </form>

                        <?php else: ?>

                            Admin Account

                        <?php endif; ?>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">No registered accounts found.</td>
            </tr>

        <?php endif; ?>

    </table>

    <br>

    <a href="logout.php">Logout</a>

</body>
</html>

<?php
$result->free();
$conn->close();
?>