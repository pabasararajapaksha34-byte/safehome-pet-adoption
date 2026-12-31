<?php

require_once __DIR__ . "/db.php";

// Validate pet ID
$pet_id = filter_var(
    $_GET["pet_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$pet_id || $pet_id <= 0) {
    http_response_code(404);
    exit("Pet not found!");
}

// Get pet details using a prepared statement
$sql = "SELECT * FROM Pets WHERE pet_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pet_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    exit("Pet not found!");
}

$pet = $result->fetch_assoc();

// Safely escape output
function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// Safely prepare image filename
$imageName = !empty($pet["image"])
    ? basename($pet["image"])
    : "";

$imagePath = $imageName !== ""
    ? "images/" . rawurlencode($imageName)
    : "images/no-image.png";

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
            width: 100%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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

        .pet-name {
            margin-bottom: 25px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .detail-box {
            background: #f1f7f1;
            padding: 15px;
            border-radius: 8px;
            overflow-wrap: anywhere;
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

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .container {
                padding: 20px 15px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .description {
                grid-column: auto;
            }

            .pet-image {
                height: 220px;
            }
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>🐾 Pet Details</h1>

        <img
            class="pet-image"
            src="<?= e($imagePath) ?>"
            alt="<?= e($pet["name"]) ?>"
            onerror="this.onerror=null; this.src='images/no-image.png';"
        >

        <h1 class="pet-name"><?= e($pet["name"]) ?></h1>

        <div class="details">

            <div class="detail-box">
                <strong>Species</strong>
                <?= e($pet["species"]) ?>
            </div>

            <div class="detail-box">
                <strong>Breed</strong>
                <?= e($pet["breed"] ?: "Not provided") ?>
            </div>

            <div class="detail-box">
                <strong>Age</strong>
                <?= e($pet["age"]) ?> Months
            </div>

            <div class="detail-box">
                <strong>Gender</strong>
                <?= e($pet["gender"]) ?>
            </div>

            <div class="detail-box">
                <strong>Status</strong>
                <?= e($pet["status"]) ?>
            </div>

            <div class="detail-box">
                <strong>Location</strong>
                <?= e($pet["location"] ?: "Not provided") ?>
            </div>

            <div class="detail-box">
                <strong>Contact Number</strong>
                <?= e($pet["contact_number"] ?: "Not provided") ?>
            </div>

            <div class="detail-box">
                <strong>Health Status</strong>
                <?= e($pet["health_status"] ?: "Not provided") ?>
            </div>

            <div class="detail-box">
                <strong>Vaccination Status</strong>
                <?= e($pet["vaccination_status"] ?: "Not provided") ?>
            </div>

            <div class="detail-box">
                <strong>Pet Size</strong>
                <?= e($pet["pet_size"] ?: "Not provided") ?>
            </div>

            <div class="detail-box">
                <strong>Temperament</strong>
                <?= e($pet["temperament"] ?: "Not provided") ?>
            </div>

            <div class="detail-box">
                <strong>Special Needs</strong>
                <?= e($pet["special_needs"] ?: "None") ?>
            </div>

            <div class="detail-box description">
                <strong>Description</strong>
                <?= e($pet["description"] ?: "No description available.") ?>
            </div>

        </div>

        <a href="customer_pets.php" class="back-btn">
            ⬅ Back to Pets
        </a>

    </div>

</body>
</html>