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
$pet = null;

// Get pet details
if (isset($_GET["pet_id"])) {

    $pet_id = filter_var($_GET["pet_id"], FILTER_VALIDATE_INT);

    if ($pet_id !== false && $pet_id > 0) {

        $stmt = $conn->prepare(
            "SELECT * FROM Pets WHERE pet_id = ?"
        );

        $stmt->bind_param("i", $pet_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $pet = $result->fetch_assoc();

        $stmt->close();
    }
}

// Update pet details
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {

    // CSRF validation
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("Invalid request. Please refresh the page and try again.");
    }

    $pet_id = filter_var($_POST["pet_id"] ?? null, FILTER_VALIDATE_INT);

    $name = trim($_POST["name"] ?? "");
    $species = trim($_POST["species"] ?? "");
    $breed = trim($_POST["breed"] ?? "");
    $age = filter_var($_POST["age"] ?? null, FILTER_VALIDATE_INT);
    $gender = trim($_POST["gender"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $image = trim($_POST["image"] ?? "");
    $status = trim($_POST["status"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $contact_number = trim($_POST["contact_number"] ?? "");
    $health_status = trim($_POST["health_status"] ?? "");
    $vaccination_status = trim($_POST["vaccination_status"] ?? "");
    $pet_size = trim($_POST["pet_size"] ?? "");
    $temperament = trim($_POST["temperament"] ?? "");
    $special_needs = trim($_POST["special_needs"] ?? "");

    $allowedSpecies = ["Dog", "Cat", "Rabbit", "Bird", "Fish", "Other"];
    $allowedGenders = ["Male", "Female"];
    $allowedStatuses = ["Available", "Adopted"];
    $allowedHealth = ["Healthy", "Under Treatment", "Special Care Needed"];
    $allowedVaccination = ["Completed", "Not Completed", "Unknown"];
    $allowedSizes = ["Small", "Medium", "Large"];

    if (
        $pet_id === false || $pet_id <= 0 ||
        $name === "" ||
        !in_array($species, $allowedSpecies, true) ||
        $age === false || $age < 0 ||
        !in_array($gender, $allowedGenders, true) ||
        $description === "" ||
        !in_array($status, $allowedStatuses, true) ||
        $location === "" ||
        $contact_number === "" ||
        !in_array($health_status, $allowedHealth, true) ||
        !in_array($vaccination_status, $allowedVaccination, true) ||
        !in_array($pet_size, $allowedSizes, true)
    ) {

        $message = "Please enter valid pet details.";

    } else {

        try {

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

            $stmt->execute();
            $stmt->close();

            $message = "Pet updated successfully!";

            // Rotate CSRF token
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

        } catch (mysqli_sql_exception $e) {

            error_log("Update Pet Error: " . $e->getMessage());

            $message = "Unable to update pet. Please try again.";
        }
    }

    // Reload pet details
    if ($pet_id !== false && $pet_id > 0) {

        $stmt = $conn->prepare(
            "SELECT * FROM Pets WHERE pet_id = ?"
        );

        $stmt->bind_param("i", $pet_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $pet = $result->fetch_assoc();

        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Pet - SafeHome</title>
<style>
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; background: #f4f7f5; margin: 0; padding: 30px 15px; color: #263b32; }
.container { max-width: 680px; margin: auto; background: white; padding: 30px; border-radius: 14px; box-shadow: 0 3px 14px rgba(0,0,0,.1); }
h1, h2 { text-align: center; color: #245c3a; }
label { display: block; font-weight: bold; margin-top: 15px; }
input, select, textarea { width: 100%; padding: 11px; margin-top: 7px; border: 1px solid #cbd5ce; border-radius: 7px; font-size: 15px; }
textarea { resize: vertical; }
button, .back-btn { display: block; width: 100%; background: #286b52; color: white; padding: 13px; border: 0; border-radius: 7px; margin-top: 22px; cursor: pointer; font-size: 16px; text-align: center; text-decoration: none; }
button:hover, .back-btn:hover { background: #194c39; }
.back-btn { background: #64786d; margin-top: 12px; }
.message { text-align: center; color: #21834a; font-weight: bold; }
</style>
</head>
<body>
<div class="container">
<h1>🐾 SafeHome</h1>
<h2>Update Pet Details</h2>
<p class="message"><?php echo htmlspecialchars($message); ?></p>
<?php if ($pet): ?>
<form method="POST">

<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>"
>

<input type="hidden" name="pet_id" value="<?php echo $pet['pet_id']; ?>">
<label>Pet Name:</label>
<input type="text" name="name" value="<?php echo htmlspecialchars($pet['name']); ?>" required>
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
<input type="text" name="breed" value="<?php echo htmlspecialchars($pet['breed']); ?>">
<label>Age (Months):</label>

<input type="number" name="age" min="0" step="1" value="<?php echo htmlspecialchars((string)$pet['age']); ?>" required>
<label>Gender:</label>
<select name="gender" required>
<option value="Male" <?php if ($pet['gender'] == 'Male') echo 'selected'; ?>>Male</option>
<option value="Female" <?php if ($pet['gender'] == 'Female') echo 'selected'; ?>>Female</option>
</select>
<label>Description:</label>
<textarea name="description" rows="4" required><?php echo htmlspecialchars($pet['description']); ?></textarea>
<label>Image File Name:</label>
<input type="text" name="image" value="<?php echo htmlspecialchars($pet['image']); ?>">
<label>Status:</label>
<select name="status" required>
<option value="Available" <?php if ($pet['status'] == 'Available') echo 'selected'; ?>>Available</option>
<option value="Adopted" <?php if ($pet['status'] == 'Adopted') echo 'selected'; ?>>Adopted</option>
</select>
<label>Location:</label>
<input type="text" name="location" value="<?php echo htmlspecialchars($pet['location'] ?? ''); ?>" required>
<label>Contact Number:</label>
<input type="tel" name="contact_number" value="<?php echo htmlspecialchars($pet['contact_number'] ?? ''); ?>" required>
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
<input type="text" name="temperament" value="<?php echo htmlspecialchars($pet['temperament'] ?? ''); ?>">
<label>Special Needs:</label>
<textarea name="special_needs" rows="3"><?php echo htmlspecialchars($pet['special_needs'] ?? ''); ?></textarea>
<button type="submit" name="update"> Update Pet</button>
</form>
<?php else: ?>
<p>Pet not found. Please select a valid Pet ID.</p>
<?php endif; ?>
<a href="available_pets.php" class="back-btn">⬅ Back to View Pets</a>
<a href="pet_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
<a href="../index.php" class="back-btn">⬅ Back to Home</a>
</div>
</body>
</html>