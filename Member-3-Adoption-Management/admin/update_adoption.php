
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

// Only admin can update requests
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Access denied.");
}

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_requests.php");
    exit;
}

// Validate CSRF token
$submittedToken = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["csrf_token"]) ||
    !is_string($submittedToken) ||
    !hash_equals($_SESSION["csrf_token"], $submittedToken)
) {
    http_response_code(403);
    exit("Invalid or expired request. Please go back and try again.");
}

$requestId = filter_input(INPUT_POST, "request_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

if (!$requestId || !in_array($status, ["Approved", "Rejected"], true)) {
    exit("Invalid request information.");
}

// Find the request and its pet
$stmt = $conn->prepare(
    "SELECT pet_id, request_status
     FROM adoption_requests
     WHERE request_id = ?"
);

if (!$stmt) {
    exit("Database error.");
}

$stmt->bind_param("i", $requestId);
$stmt->execute();
$request = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$request) {
    exit("Adoption request not found.");
}

if ($request["request_status"] !== "Pending") {
    header("Location: manage_requests.php");
    exit;
}

$petId = (int)$request["pet_id"];

$conn->begin_transaction();

try {

    if ($status === "Approved") {

        // Approve only if the pet is still available
        $petStmt = $conn->prepare(
            "UPDATE Pets
             SET status = 'Adopted'
             WHERE pet_id = ? AND status = 'Available'"
        );

        $petStmt->bind_param("i", $petId);
        $petStmt->execute();

        if ($petStmt->affected_rows !== 1) {
            $petStmt->close();
            throw new Exception("This pet is no longer available.");
        }

        $petStmt->close();

    }

    // Update the adoption request status
    $updateStmt = $conn->prepare(
        "UPDATE adoption_requests
         SET request_status = ?
         WHERE request_id = ? AND request_status = 'Pending'"
    );

    $updateStmt->bind_param("si", $status, $requestId);
    $updateStmt->execute();

    if ($updateStmt->affected_rows !== 1) {
        $updateStmt->close();
        throw new Exception("Unable to update the request.");
    }

    $updateStmt->close();

    $conn->commit();

    header("Location: manage_requests.php?updated=1");
    exit;

} catch (Exception $e) {

    $conn->rollback();

    echo "Update failed: " . htmlspecialchars($e->getMessage());
    echo '<br><a href="manage_requests.php">Back to Requests</a>';
    exit;
}
?>
