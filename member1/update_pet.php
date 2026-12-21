<?php
include 'db.php';
$message = "";
$pet = null;
// Get pet details
if (isset($_GET['pet_id'])) {
    $pet_id = (int) $_GET['pet_id'];
    $sql = "SELECT * FROM Pets WHERE pet_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pet = $result->fetch_assoc();
    $stmt->close();
}
// Update pet details
if (isset($_POST['update'])) {
    $pet_id = (int) $_POST['pet_id'];
    $name = $_POST['name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $description = $_POST['description'];
    $image = $_POST['image'];
    $status = $_POST['status'];
    $sql = "UPDATE Pets SET
            name = ?,
            species = ?,
            breed = ?,
            age = ?,
            gender = ?,
            description = ?,
            image = ?,
            status = ?
            WHERE pet_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssissssi",
        $name,
        $species,
        $breed,
        $age,
        $gender,
        $description,
        $image,
        $status,
        $pet_id
    );
    if ($stmt->execute()) {
        $message = "Pet updated successfully!";
        $sql = "SELECT * FROM Pets WHERE pet_id = ?";
        $stmt2 = $conn->prepare($sql);
        $stmt2->bind_param("i", $pet_id);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $pet = $result->fetch_assoc();
        $stmt2->close();
    } else {
        $message = "Error updating pet.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Pet - SafeHome</title>
</head>
<body>
<h1>SafeHome</h1>
<h2>Update Pet Details</h2>
<p><?php echo htmlspecialchars($message); ?></p>
<?php if ($pet): ?>
<form method="POST">
<input type="hidden" name="pet_id"
       value="<?php echo $pet['pet_id']; ?>">
<label>Pet Name:</label><br>
<input type="text" name="name"
       value="<?php echo htmlspecialchars($pet['name']); ?>" required>
<br><br>
<label>Species:</label><br>
<input type="text" name="species"
       value="<?php echo htmlspecialchars($pet['species']); ?>" required>
<br><br>
<label>Breed:</label><br>
<input type="text" name="breed"
       value="<?php echo htmlspecialchars($pet['breed']); ?>">
<br><br>
<label>Age:</label><br>
<input type="number" name="age" min="0"
       value="<?php echo $pet['age']; ?>" required>
<br><br>
<label>Gender:</label><br>
<select name="gender" required>
    <option value="Male" <?php if ($pet['gender'] == 'Male') echo 'selected'; ?>>Male</option>
    <option value="Female" <?php if ($pet['gender'] == 'Female') echo 'selected'; ?>>Female</option>
</select>
<br><br>
<label>Description:</label><br>
<textarea name="description" rows="5" required><?php echo htmlspecialchars($pet['description']); ?></textarea>
<br><br>
<label>Image File Name:</label><br>
<input type="text" name="image"
       value="<?php echo htmlspecialchars($pet['image']); ?>">
<br><br>
<label>Status:</label><br>
<select name="status" required>
    <option value="Available" <?php if ($pet['status'] == 'Available') echo 'selected'; ?>>Available</option>
    <option value="Adopted" <?php if ($pet['status'] == 'Adopted') echo 'selected'; ?>>Adopted</option>
</select>
<br><br>
<button type="submit" name="update">Update Pet</button>
</form>
<?php else: ?>
<p>Pet not found. Please select a valid Pet ID.</p>
<?php endif; ?>
<br>
<a href="available_pets.php">View Available Pets</a>
</body>
</html>