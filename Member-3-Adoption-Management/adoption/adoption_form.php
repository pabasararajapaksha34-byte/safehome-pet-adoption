
<?php
session_start();

require_once __DIR__ . "/../../config/database.php";

// Check whether user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../../login.php");
    exit();
}

// Get available pets
$sql = "SELECT pet_id, name, species, breed, age, gender
        FROM Pets
        WHERE status = 'Available'
        ORDER BY pet_id DESC";

$result = $conn->query($sql);

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption Form</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f2f7f3;
            color: #263b2e;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #176b45;
        }

        label {
            display: block;
            margin-top: 17px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #176b45;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #105536;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #176b45;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Pet Adoption Request</h1>

    <p>Fill in the form below to apply for pet adoption.</p>

    <form action="submit_adoption.php" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

        <label>Select Pet</label>

        <select name="pet_id" required>
            <option value="">-- Select a Pet --</option>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($pet = $result->fetch_assoc()): ?>

                    <option value="<?php echo (int)$pet["pet_id"]; ?>">
                        <?php echo htmlspecialchars($pet["name"]); ?>
                        -
                        <?php echo htmlspecialchars($pet["species"]); ?>
                        (<?php echo htmlspecialchars($pet["breed"]); ?>)
                    </option>

                <?php endwhile; ?>

            <?php else: ?>

                <option value="" disabled>No available pets</option>

            <?php endif; ?>

        </select>

        <label>Applicant Name</label>
        <input type="text"
               value="<?php echo htmlspecialchars($_SESSION["full_name"] ?? ""); ?>"
               readonly>

        <label>Email</label>
        <input type="email"
               value="<?php echo htmlspecialchars($_SESSION["email"] ?? ""); ?>"
               readonly>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               maxlength="20" required>

        <label>Address</label>
        <textarea name="address" required></textarea>

        <label>Why do you want to adopt this pet?</label>
        <textarea name="reason" required></textarea>

        <button type="submit">Submit Adoption Request</button>

    </form>

    <a class="link" href="my_requests.php">
        View My Adoption Requests
    </a>

</div>

</body>
</html>
