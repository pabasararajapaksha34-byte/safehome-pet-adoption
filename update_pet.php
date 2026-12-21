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

    $location = $_POST['location'];
    $contact_number = $_POST['contact_number'];
    $health_status = $_POST['health_status'];
    $vaccination_status = $_POST['vaccination_status'];
    $pet_size = $_POST['pet_size'];
    $temperament = $_POST['temperament'];
    $special_needs = $_POST['special_needs'];

    $sql = "UPDATE Pets SET
            name = ?,
            species = ?,
            breed = ?,
            age = ?,
            gender = ?,
            description = ?,
            image = ?,
            status = ?,
            location = ?,
            contact_number = ?,
            health_status = ?,
            vaccination_status = ?,
            pet_size = ?,
            temperament = ?,
            special_needs = ?
            WHERE pet_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssisssssssssssi",
        $name,
        $species,
        $breed,
        $age,
        $gender,
        $description,
        $image,
        $status,
        $location,
        $contact_number,
        $health_status,
        $vaccination_status,
        $pet_size,
        $temperament,
        $special_needs,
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

        $message = "Error updating pet: " . $stmt->error;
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

<style>

body {
    font-family: Arial, sans-serif;
    background: #f4f8f4;
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 650px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
}

h1, h2 {
    text-align: center;
    color: #245c3a;
}

label {
    display: block;
    font-weight: bold;
    margin-top: 15px;
}

input, select, textarea {
    width: 100%;
    padding: 11px;
    margin-top: 7px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

button {
    width: 100%;
    background: #245c3a;
    color: white;
    padding: 13px;
    border: none;
    border-radius: 7px;
    margin-top: 25px;
    cursor: pointer;
    font-size: 16px;
}

.message {
    text-align: center;
    color: green;
    font-weight: bold;
}

a {
    display: block;
    text-align: center;
    color: #245c3a;
    margin-top: 20px;
}

</style>

</head>

<body>

<div class="container">

<h1>SafeHome 🐾</h1>

<h2>Update Pet Details</h2>

<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>

<?php if ($pet): ?>

<form method="POST">

<input type="hidden" name="pet_id"
value="<?php echo $pet['pet_id']; ?>">

<label>Pet Name:</label>
<input type="text" name="name"
value="<?php echo htmlspecialchars($pet['name']); ?>" required>

<label>Species:</label>
<select name="species" required>

<option value="Dog" <?php if ($pet['species'] == 'Dog') echo 'selected'; ?>>Dog</option>
<option value="Cat" <?php if ($pet['species'] == 'Cat') echo 'selected'; ?>>Cat</option>
<option value="Rabbit" <?php if ($pet['species'] == 'Rabbit') echo 'selected'; ?>>Rabbit</option>
<option value="Bird" <?php if ($pet['species'] == 'Bird') echo 'selected'; ?>>Bird</option>
<option value="Fish" <?php if ($pet['species'] == 'Fish') echo 'selected'; ?>>Fish</option>
<option value="Other" <?php if ($pet['species'] == 'Other') echo 'selected'; ?>>Other</option>

</select>

<label>Breed:</label>
<input type="text" name="breed"
value="<?php echo htmlspecialchars($pet['breed']); ?>">

<label>Age:</label>
<input type="number" name="age" min="0"
value="<?php echo $pet['age']; ?>" required>

<label>Gender:</label>
<select name="gender" required>

<option value="Male" <?php if ($pet['gender'] == 'Male') echo 'selected'; ?>>Male</option>
<option value="Female" <?php if ($pet['gender'] == 'Female') echo 'selected'; ?>>Female</option>

</select>

<label>Description:</label>
<textarea name="description" rows="4" required><?php echo htmlspecialchars($pet['description']); ?></textarea>

<label>Image File Name:</label>
<input type="text" name="image"
value="<?php echo htmlspecialchars($pet['image']); ?>">

<label>Status:</label>
<select name="status" required>

<option value="Available" <?php if ($pet['status'] == 'Available') echo 'selected'; ?>>Available</option>
<option value="Adopted" <?php if ($pet['status'] == 'Adopted') echo 'selected'; ?>>Adopted</option>

</select>

<label>Location:</label>
<input type="text" name="location"
value="<?php echo htmlspecialchars($pet['location'] ?? ''); ?>" required>

<label>Contact Number:</label>
<input type="tel" name="contact_number"
value="<?php echo htmlspecialchars($pet['contact_number'] ?? ''); ?>" required>

<label>Health Status:</label>
<select name="health_status">

<option value="Healthy" <?php if ($pet['health_status'] == 'Healthy') echo 'selected'; ?>>Healthy</option>
<option value="Under Treatment" <?php if ($pet['health_status'] == 'Under Treatment') echo 'selected'; ?>>Under Treatment</option>
<option value="Special Care Needed" <?php if ($pet['health_status'] == 'Special Care Needed') echo 'selected'; ?>>Special Care Needed</option>

</select>

<label>Vaccination Status:</label>
<select name="vaccination_status">

<option value="Completed" <?php if ($pet['vaccination_status'] == 'Completed') echo 'selected'; ?>>Completed</option>
<option value="Not Completed" <?php if ($pet['vaccination_status'] == 'Not Completed') echo 'selected'; ?>>Not Completed</option>
<option value="Unknown" <?php if ($pet['vaccination_status'] == 'Unknown') echo 'selected'; ?>>Unknown</option>

</select>

<label>Size:</label>
<select name="pet_size">

<option value="Small" <?php if ($pet['pet_size'] == 'Small') echo 'selected'; ?>>Small</option>
<option value="Medium" <?php if ($pet['pet_size'] == 'Medium') echo 'selected'; ?>>Medium</option>
<option value="Large" <?php if ($pet['pet_size'] == 'Large') echo 'selected'; ?>>Large</option>

</select>

<label>Temperament:</label>
<input type="text" name="temperament"
value="<?php echo htmlspecialchars($pet['temperament'] ?? ''); ?>">

<label>Special Needs:</label>
<textarea name="special_needs" rows="3"><?php echo htmlspecialchars($pet['special_needs'] ?? ''); ?></textarea>

<button type="submit" name="update">Update Pet</button>

</form>

<?php else: ?>

<p>Pet not found. Please select a valid Pet ID.</p>

<?php endif; ?>

<a href="available_pets.php">← View Available Pets</a>

</div>

</body>
</html>