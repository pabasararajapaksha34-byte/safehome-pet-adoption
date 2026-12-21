<?php
include 'db.php';

if (!isset($_GET['pet_id'])) {
    die("Pet not found!");
}

$pet_id = $_GET['pet_id'];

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
<html>
<head>
    <title>Pet Details - SafeHome</title>

    <style>
        body {
            font-family: Arial;
            background: #f1f6f2;
            margin: 0;
        }

        .container {
            width: 80%;
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        img {
            width: 100%;
            max-width: 400px;
            height: 300px;
            object-fit: contain;
            display: block;
            margin: auto;
        }

        h1 {
            color: #245c46;
            text-align: center;
        }

        .details {
            line-height: 2;
            font-size: 17px;
        }

        .back {
            display: inline-block;
            background: #245c46;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1><?php echo htmlspecialchars($pet['name']); ?></h1>

    <img src="images/<?php echo htmlspecialchars($pet['image']); ?>" alt="Pet Photo">

    <div class="details">

        <p><b>Species:</b>
        <?php echo htmlspecialchars($pet['species']); ?></p>

        <p><b>Breed:</b>
        <?php echo htmlspecialchars($pet['breed']); ?></p>

        <p><b>Age:</b>
        <?php echo htmlspecialchars($pet['age']); ?></p>

        <p><b>Gender:</b>
        <?php echo htmlspecialchars($pet['gender']); ?></p>

        <p><b>Description:</b>
        <?php echo htmlspecialchars($pet['description']); ?></p>

        <p><b>Status:</b>
        <?php echo htmlspecialchars($pet['status']); ?></p>

        <p><strong>Location:</strong>
        <?php echo htmlspecialchars($pet['location'] ?? 'Not provided'); ?>
        </p>

        <p><strong>Contact Number:</strong>
        <?php echo htmlspecialchars($pet['contact_number'] ?? 'Not provided'); ?>
        </p>

        <p><strong>Health Status:</strong>
        <?php echo htmlspecialchars($pet['health_status'] ?? 'Not provided'); ?>
        </p>

        <p><strong>Vaccination:</strong>
        <?php echo htmlspecialchars($pet['vaccination_status'] ?? 'Not provided'); ?>
        </p>

        <p><strong>Size:</strong>
        <?php echo htmlspecialchars($pet['pet_size'] ?? 'Not provided'); ?>
        </p>

        <p><strong>Temperament:</strong>
        <?php echo htmlspecialchars($pet['temperament'] ?? 'Not provided'); ?>
        </p>

        <p><strong>Special Needs:</strong>
        <?php echo htmlspecialchars($pet['special_needs'] ?? 'None'); ?>
        </p>
    </div>

</div>

<a href="customer_pets.php" style="display:inline-block; background:#245c3a; color:white; padding:12px 22px; text-decoration:none; border-radius:7px; margin:20px;">
    ← Back to Pets
</a>
</body>
</html>
