
<?php

session_start();

require_once __DIR__ . "/db.php";

// Admin authentication
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../Member-1-User-Management/admin-login.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {

    // CSRF validation
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("Invalid request. Please refresh the page and try again.");
    }

    $name = trim($_POST["name"] ?? "");
    $species = trim($_POST["species"] ?? "");
    $breed = trim($_POST["breed"] ?? "");
    $age = filter_var($_POST["age"] ?? null, FILTER_VALIDATE_INT);
    $gender = trim($_POST["gender"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $image = trim($_POST["image"] ?? "");
    $status = "Available";
    $location = trim($_POST["location"] ?? "");
    $contact_number = trim($_POST["contact_number"] ?? "");
    $health_status = trim($_POST["health_status"] ?? "");
    $vaccination_status = trim($_POST["vaccination_status"] ?? "");
    $pet_size = trim($_POST["pet_size"] ?? "");
    $temperament = trim($_POST["temperament"] ?? "");
    $special_needs = trim($_POST["special_needs"] ?? "");

    $allowedSpecies = ["Dog", "Cat", "Rabbit", "Bird", "Fish", "Other"];
    $allowedGenders = ["Male", "Female"];
    $allowedHealth = ["Healthy", "Under Treatment", "Special Care Needed"];
    $allowedVaccination = ["Completed", "Not Completed", "Unknown"];
    $allowedSizes = ["Small", "Medium", "Large"];

    if (
        $name === "" ||
        !in_array($species, $allowedSpecies, true) ||
        $age === false ||
        $age < 0 ||
        !in_array($gender, $allowedGenders, true) ||
        $description === "" ||
        $location === "" ||
        $contact_number === "" ||
        !in_array($health_status, $allowedHealth, true) ||
        !in_array($vaccination_status, $allowedVaccination, true) ||
        !in_array($pet_size, $allowedSizes, true)
    ) {
        $message = "Please enter valid pet details.";

    } else {

        try {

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

            $stmt->execute();
            $stmt->close();

            $message = "Pet added successfully!";

            // Rotate CSRF token after successful submission
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

        } catch (mysqli_sql_exception $e) {

            error_log("Add Pet Error: " . $e->getMessage());

            $message = "Unable to add pet. Please try again.";

        }
    }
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

<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>"
>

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

<label>Age (Months):</label>
<input type="number" name="age" min="0" step="1" required>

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
   <a href="pet_dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
