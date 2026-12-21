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

    $location = $_POST['location'];
    $contact_number = $_POST['contact_number'];
    $health_status = $_POST['health_status'];
    $vaccination_status = $_POST['vaccination_status'];
    $pet_size = $_POST['pet_size'];
    $temperament = $_POST['temperament'];
    $special_needs = $_POST['special_needs'];

    $sql = "INSERT INTO Pets
    (name, species, breed, age, gender, description, image, status,
    location, contact_number, health_status, vaccination_status,
    pet_size, temperament, special_needs)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssisssssssssss",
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
        $special_needs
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
    font-weight: bold;
    display: block;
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

button:hover {
    background: #173f27;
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

<h2>Add New Pet</h2>

<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>

<form method="POST" action="">

<label>Pet Name:</label>
<input type="text" name="name" required>

<label>Species:</label>
<select name="species" required>
    <option value="">Select Species</option>
    <option value="Dog">Dog</option>
    <option value="Cat">Cat</option>
    <option value="Rabbit">Rabbit</option>
    <option value="Bird">Bird</option>
    <option value="Fish">Fish</option>
    <option value="Other">Other</option>
</select>

<label>Breed:</label>
<input type="text" name="breed">

<label>Age:</label>
<input type="number" name="age" min="0" required>

<label>Gender:</label>
<select name="gender" required>
    <option value="">Select Gender</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
</select>

<label>Description:</label>
<textarea name="description" rows="4" required></textarea>

<label>Image File Name:</label>
<input type="text" name="image" placeholder="example.jpg">

<label>Location:</label>
<input type="text" name="location" required>

<label>Contact Number:</label>
<input type="tel" name="contact_number" required>

<label>Health Status:</label>
<select name="health_status">
    <option value="Healthy">Healthy</option>
    <option value="Under Treatment">Under Treatment</option>
    <option value="Special Care Needed">Special Care Needed</option>
</select>

<label>Vaccination Status:</label>
<select name="vaccination_status">
    <option value="Completed">Completed</option>
    <option value="Not Completed">Not Completed</option>
    <option value="Unknown">Unknown</option>
</select>

<label>Size:</label>
<select name="pet_size">
    <option value="Small">Small</option>
    <option value="Medium">Medium</option>
    <option value="Large">Large</option>
</select>

<label>Temperament:</label>
<input type="text" name="temperament"
placeholder="Friendly, Calm, Playful">

<label>Special Needs:</label>
<textarea name="special_needs" rows="3"></textarea>

<button type="submit" name="submit">Add Pet</button>

</form>

<a href="available_pets.php">View Available Pets</a>
</div>
<div class="back-dashboard">
    <a href="payment_dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
