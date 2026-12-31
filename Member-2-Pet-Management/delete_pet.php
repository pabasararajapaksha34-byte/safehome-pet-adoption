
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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {

    // CSRF validation
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("Invalid request. Please refresh the page and try again.");
    }

    $pet_id = filter_var(
        $_POST["pet_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($pet_id === false || $pet_id <= 0) {

        $message = "Please enter a valid Pet ID.";

    } else {

        try {

            // Check whether pet exists
            $check_stmt = $conn->prepare(
                "SELECT pet_id FROM Pets WHERE pet_id = ?"
            );

            $check_stmt->bind_param("i", $pet_id);
            $check_stmt->execute();

            $result = $check_stmt->get_result();
            $petExists = $result->num_rows > 0;

            $check_stmt->close();

            if ($petExists) {

                // Delete pet using prepared statement
                $stmt = $conn->prepare(
                    "DELETE FROM Pets WHERE pet_id = ?"
                );

                $stmt->bind_param("i", $pet_id);
                $stmt->execute();

                if ($stmt->affected_rows === 1) {

                    $message = "Pet deleted successfully!";

                    // Rotate CSRF token after successful deletion
                    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                } else {

                    $message = "Pet could not be deleted.";
                }

                $stmt->close();

            } else {

                $message = "Pet not found!";
            }

        } catch (mysqli_sql_exception $e) {

            // Foreign key restriction protects adoption history
            if ((int)$e->getCode() === 1451) {

                $message = "Cannot delete this pet because adoption requests are linked to it.";

            } else {

                error_log("Delete Pet Error: " . $e->getMessage());

                $message = "Unable to delete pet. Please try again.";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Pet - SafeHome</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            margin: 0;
            padding: 30px 15px;
            color: #263b32;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 14px rgba(0, 0, 0, 0.1);
        }

        h1, h2 {
            text-align: center;
            color: #245c3a;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #cbd5ce;
            border-radius: 7px;
            font-size: 15px;
        }

        button, .back-btn {
            display: block;
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            margin-top: 18px;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            text-decoration: none;
        }

        button {
            background: #b83232;
            color: white;
        }

        button:hover {
            background: #922525;
        }

        .back-btn {
            background: #286b52;
            color: white;
        }

        .back-btn:hover {
            background: #194c39;
        }

        .message {
            text-align: center;
            font-weight: bold;
            overflow-wrap: anywhere;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🐾 SafeHome</h1>

    <h2>Delete Pet</h2>

    <p class="message">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this pet?');">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>Enter Pet ID:</label>

        <input
            type="number"
            name="pet_id"
            min="1"
            step="1"
            required
        >

        <button type="submit" name="delete">
            Delete Pet
        </button>

    </form>

    <a href="pet_dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>

    <a href="available_pets.php" class="back-btn">
        View Available Pets
    </a>

    <a href="../index.php" class="back-btn">
        ← Back to Home
    </a>

</div>

</body>
</html>
