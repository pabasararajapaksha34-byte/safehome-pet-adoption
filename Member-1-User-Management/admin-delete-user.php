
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

// Only POST requests are allowed
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin-dashboard.php");
    exit();
}

// Verify CSRF token
$sessionToken = $_SESSION["csrf_token"] ?? "";
$postToken = $_POST["csrf_token"] ?? "";

if (
    $sessionToken === "" ||
    $postToken === "" ||
    !hash_equals($sessionToken, $postToken)
) {
    http_response_code(403);
    exit("Invalid request!");
}

// Validate user ID
$user_id = filter_input(
    INPUT_POST,
    "user_id",
    FILTER_VALIDATE_INT
);

if (!$user_id || $user_id <= 0) {
    header("Location: admin-dashboard.php?message=invalid");
    exit();
}

// Delete normal users only
$stmt = $conn->prepare(
    "DELETE FROM users
     WHERE user_id = ? AND role = 'user'"
);

if (!$stmt) {
    header("Location: admin-dashboard.php?message=error");
    exit();
}

$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {

    if ($stmt->affected_rows === 1) {
        $message = "deleted";
    } else {
        $message = "notfound";
    }

} else {
    $message = "error";
}

$stmt->close();
$conn->close();

// Redirect back to dashboard
header("Location: admin-dashboard.php?message=" . $message);
exit();
?>
