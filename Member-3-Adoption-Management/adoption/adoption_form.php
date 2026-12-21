
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$full_name = $_SESSION["full_name"] ?? "";
$email = $_SESSION["email"] ?? "";

$sql = "SELECT pet_id, name, species, breed, age, gender
        FROM Pets
        WHERE status = 'Available'
        ORDER BY pet_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption Application</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #ccc;
        }

        h2 {
            color: #14532d;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            background: #166534;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #14532d;
        }

        .message {
            color: #b91c1c;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Pet Adoption Application</h2>

    <?php if (isset($_GET["error"])): ?>
        <p class="message">Please fill in all required fields correctly.</p>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>

    <form action="submit_adoption.php" method="POST" id="adoptionForm">

        <label>Select Pet</label>

        <select name="pet_id" id="pet_id" required>
            <option value="">-- Select a Pet --</option>

            <?php while ($pet = $result->fetch_assoc()): ?>
                <option value="<?php echo $pet["pet_id"]; ?>">
                    <?php
                    echo htmlspecialchars(
                        $pet["name"] . " - " .
                        $pet["species"] . " (" .
                        $pet["breed"] . ")"
                    );
                    ?>
                </option>
            <?php endwhile; ?>

        </select>

        <label>Applicant Name</label>
        <input type="text"
               name="applicant_name"
               value="<?php echo htmlspecialchars($full_name); ?>"
               readonly>

        <label>Email</label>
        <input type="email"
               name="applicant_email"
               value="<?php echo htmlspecialchars($email); ?>"
               readonly>

        <label>Phone Number</label>
        <input type="tel"
               name="phone"
               id="phone"
               required
               maxlength="20">

        <label>Address</label>
        <textarea name="address"
                  id="address"
                  rows="3"
                  required></textarea>

        <label>Why do you want to adopt this pet?</label>
        <textarea name="reason"
                  id="reason"
                  rows="4"
                  required></textarea>

        <button type="submit">Submit Adoption Request</button>

    </form>

    <?php else: ?>

        <p>No available pets at the moment.</p>

    <?php endif; ?>

</div>

<script src="../js/adoption.js"></script>

</body>
</html>

