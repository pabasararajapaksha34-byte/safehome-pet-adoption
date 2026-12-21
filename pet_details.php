<?php
include 'db.php';

if (!isset($_GET['pet_id'])) {
    die("Pet not found!");
}

$pet_id = intval($_GET['pet_id']);

$sql = "SELECT * FROM Pets WHERE pet_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pet_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Pet not found!");
}

$pet = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pet Details - SafeHome</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f8f4;
    padding: 30px 15px;
}

.container {
    max-width: 900px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h1 {
    color: #245c3a;
    text-align: center;
    margin-bottom: 25px;
}

.pet-image {
    width: 100%;
    max-width: 400px;
    height: 300px;
    object-fit: contain;
    display: block;
    margin: 0 auto 25px;
    background: #f5f5f5;
    border-radius: 10px;
}

.details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.detail-box {
    background: #f1f7f1;
    padding: 15px;
    border-radius: 8px;
}

.detail-box strong {
    color: #245c3a;
    display: block;
    margin-bottom: 7px;
}

.description {
    grid-column: 1 / -1;
}

.back-btn {
    display: inline-block;
    background: #245c3a;
    color: white;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 7px;
    margin-top: 25px;
}

.back-btn:hover {
    background: #174329;
}

@media(max-width: 600px) {
    .details {
        grid-template-columns: 1fr;
    }
}

</style>
</head>

<body>

<div class="container">

<h1>🐾 Pet Details</h1>

<img
    class="pet-image"
    src="images/<?php echo htmlspecialchars($pet['image'] ?? ''); ?>"
    alt="Pet Image"
>

<h1><?php echo htmlspecialchars($pet['name']); ?></h1>

<div class="details">

    <div class="detail-box">
        <strong>Species</strong>
        <?php echo htmlspecialchars($pet['species']); ?>
    </div>

    <div class="detail-box">
        <strong>Breed</strong>
        <?php echo htmlspecialchars($pet['breed']); ?>
    </div>

    <div class="detail-box">
        <strong>Age</strong>
        <?php echo htmlspecialchars($pet['age']); ?> Months
    </div>

    <div class="detail-box">
        <strong>Gender</strong>
        <?php echo htmlspecialchars($pet['gender']); ?>
    </div>

    <div class="detail-box">
        <strong>Status</strong>
        <?php echo htmlspecialchars($pet['status']); ?>
    </div>

    <div class="detail-box">
        <strong>Location</strong>
        <?php echo htmlspecialchars($pet['location'] ?? 'Not provided'); ?>
    </div>

    <div class="detail-box">
        <strong>Contact Number</strong>
        <?php echo htmlspecialchars($pet['contact_number'] ?? 'Not provided'); ?>
    </div>

    <div class="detail-box">
        <strong>Health Status</strong>
        <?php echo htmlspecialchars($pet['health_status'] ?? 'Not provided'); ?>
    </div>

    <div class="detail-box">
        <strong>Vaccination Status</strong>
        <?php echo htmlspecialchars($pet['vaccination_status'] ?? 'Not provided'); ?>
    </div>

    <div class="detail-box">
        <strong>Pet Size</strong>
        <?php echo htmlspecialchars($pet['pet_size'] ?? 'Not provided'); ?>
    </div>

    <div class="detail-box">
        <strong>Temperament</strong>
        <?php echo htmlspecialchars($pet['temperament'] ?? 'Not provided'); ?>
    </div>

    <div class="detail-box">
        <strong>Special Needs</strong>
        <?php echo htmlspecialchars($pet['special_needs'] ?? 'None'); ?>
    </div>

    <div class="detail-box description">
        <strong>Description</strong>
        <?php echo htmlspecialchars($pet['description']); ?>
    </div>

</div>

<a href="customer_pets.php" class="back-btn">
    ⬅ Back to Pets
</a>

</div>

</body>
</html>