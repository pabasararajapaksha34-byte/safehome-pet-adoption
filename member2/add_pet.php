<?php
include 'db.php';
$message = "";
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $species = $_POST['species'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $description = $_POST['description'];
    $image = $_POST['image'];
    $status = "Available";
    $sql = "INSERT INTO Pets
    (name, species, breed, age, gender, description, image, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssissss",
        $name,
        $species,
        $breed,
        $age,
        $gender,
        $description,
        $image,
        $status
    );
    if ($stmt->execute()) {
        $message = "Pet added successfully!";
    } else {
        $message = "Error adding pet: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Pet - SafeHome</title>
</head>
<body>
    <h1>SafeHome</h1>
    <h2>Add New Pet</h2>
    <p><?php echo htmlspecialchars($message); ?></p>
    <form method="POST" action="">
        <label for="name">Pet Name:</label><br>
        <input type="text" id="name" name="name" required>
        <br><br>
        <label for="species">Species:</label><br>
        <select id="species" name="species" required>
            <option value="">Select Species</option>
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Rabbit">Rabbit</option>
            <option value="Bird">Bird</option>
            <option value="Other">Other</option>
        </select>
        <br><br>
        <label for="breed">Breed:</label><br>
        <input type="text" id="breed" name="breed">
        <br><br>
        <label for="age">Age:</label><br>
        <input type="number" id="age" name="age" min="0" required>
        <br><br>
        <label for="gender">Gender:</label><br>
        <select id="gender" name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <br><br>
        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="5" required></textarea>
        <br><br>
        <label for="image">Image File Name:</label><br>
        <input type="text" id="image" name="image" placeholder="example.jpg">
        <br><br>
        <button type="submit" name="submit">Add Pet</button>
    </form>
    
    <br>
    <a href="available_pets.php">View Available Pets</a>
</body>
</html>