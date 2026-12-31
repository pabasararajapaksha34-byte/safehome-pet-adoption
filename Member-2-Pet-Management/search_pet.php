<?php

require_once __DIR__ . "/db.php";

$search = trim($_GET["search"] ?? "");
$result = null;

if ($search !== "") {

    $sql = "SELECT pet_id, name, species, breed, age, gender, status
            FROM Pets
            WHERE status = 'Available'
            AND (
                name LIKE ?
                OR species LIKE ?
                OR breed LIKE ?
            )
            ORDER BY pet_id DESC";

    $stmt = $conn->prepare($sql);

    $keyword = "%" . $search . "%";

    $stmt->bind_param(
        "sss",
        $keyword,
        $keyword,
        $keyword
    );

    $stmt->execute();

    $result = $stmt->get_result();
}

function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Pets - SafeHome</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            margin: 0;
            color: #263b32;
        }

        header {
            background: #286b52;
            color: white;
            text-align: center;
            padding: 25px 15px;
        }

        .container {
            width: 92%;
            max-width: 850px;
            margin: 35px auto;
        }

        .panel,
        .pet-result {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }

        form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input[type="text"] {
            flex: 1;
            min-width: 200px;
            padding: 12px;
            border: 1px solid #cbd5ce;
            border-radius: 7px;
            font-size: 15px;
        }

        button,
        .btn {
            background: #286b52;
            color: white;
            border: 0;
            border-radius: 7px;
            padding: 12px 20px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        button:hover,
        .btn:hover {
            background: #194c39;
        }

        .pet-result h3 {
            color: #245c3a;
            margin-top: 0;
        }

        .footer-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .back {
            background: #64786d;
        }

        .no-results {
            text-align: center;
        }

        @media(max-width: 600px) {

            .container {
                margin: 20px auto;
            }

            .panel,
            .pet-result {
                padding: 18px;
            }

            form {
                flex-direction: column;
            }

            input[type="text"] {
                width: 100%;
            }

            .footer-buttons {
                flex-direction: column;
            }

            .footer-buttons a {
                text-align: center;
            }
        }

    </style>

</head>

<body>

<header>

    <h1>🐾 SafeHome</h1>

    <h2>Search Pets</h2>

    <p>Find your new companion</p>

</header>

<div class="container">

    <div class="panel">

        <form method="GET" action="">

            <input
                type="text"
                name="search"
                placeholder="Enter pet name, species or breed"
                value="<?= e($search) ?>"
                maxlength="100"
                required
            >

            <button type="submit">🔍 Search</button>

        </form>

    </div>

    <?php if ($result !== null): ?>

        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="pet-result">

                    <h3><?= e($row["name"]) ?></h3>

                    <p>
                        <strong>Species:</strong>
                        <?= e($row["species"]) ?>
                    </p>

                    <p>
                        <strong>Breed:</strong>
                        <?= e($row["breed"] ?: "Not provided") ?>
                    </p>

                    <p>
                        <strong>Age:</strong>
                        <?= e($row["age"]) ?> Months
                    </p>

                    <p>
                        <strong>Gender:</strong>
                        <?= e($row["gender"]) ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <?= e($row["status"]) ?>
                    </p>

                    <a
                        class="btn"
                        href="pet_details.php?pet_id=<?= (int)$row["pet_id"] ?>"
                    >
                        View Details
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="panel no-results">

                <p>🐾 No available pets found!</p>

            </div>

        <?php endif; ?>

    <?php endif; ?>

    <div class="footer-buttons">

        <a class="btn" href="customer_pets.php">
            ⬅ View Available Pets
        </a>

        <a class="btn back" href="../index.php">
            ⬅ Back to Home
        </a>

    </div>

</div>

</body>
</html>