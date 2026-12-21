<?php
include 'db.php';
$message = "";
// Delete pet when form is submitted
if (isset($_POST['delete'])) {
    $pet_id = (int) $_POST['pet_id'];
    // Check whether pet exists
    $check_sql = "SELECT pet_id FROM Pets WHERE pet_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $pet_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    if ($result->num_rows > 0) {
        // Delete pet
        $sql = "DELETE FROM Pets WHERE pet_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $pet_id);
        if ($stmt->execute()) {
            $message = "Pet deleted successfully!";
        } else {
            $message = "Cannot delete this pet. It may have adoption requests.";
        }
        $stmt->close();
    } else {
        $message = "Pet not found!";
    }
    $check_stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Delete Pet - SafeHome</title>
</head>
<body>
<h1>SafeHome</h1>
<h2>Delete Pet</h2>
<p><?php echo htmlspecialchars($message); ?></p>
<form method="POST" onsubmit="return confirm('Are you sure you want to delete this pet?');">
    <label>Enter Pet ID:</label><br>
    <input type="number" name="pet_id" min="1" required>
    <br><br>
    <button type="submit" name="delete">Delete Pet</button>
</form>
<div class="back-dashboard">
    <a href="payment_dashboard.php">← Back to Dashboard</a>
</div>
<br>
<a href="available_pets.php">View Available Pets</a>
</body>
</html>