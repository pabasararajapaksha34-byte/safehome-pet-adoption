
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

/*
    Check whether the user is logged in.
*/
if (!isset($_SESSION["user_id"])) {
    header("Location: ../../Member-1-User-Management/login.php");
    exit;
}

/*
    Only POST requests are allowed.
*/
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: available_pets.php");
    exit;
}

// Validate CSRF token.
$submittedToken = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["csrf_token"]) ||
    !is_string($submittedToken) ||
    !hash_equals($_SESSION["csrf_token"], $submittedToken)
) {
    showError("Invalid or expired form submission. Please go back and try again.");
}

/*
    Get logged-in user ID.
*/
$userId = (int) $_SESSION["user_id"];

/*
    Get form data.
    These names must match the names in adoption_form.php.
*/
$petId = isset($_POST["pet_id"]) ? (int) $_POST["pet_id"] : 0;

$applicantName = trim($_POST["applicant_name"] ?? "");
$applicantEmail = trim($_POST["applicant_email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$address = trim($_POST["address"] ?? "");
$reason = trim($_POST["reason"] ?? "");

/*
    Display an error message.
*/
function showError($message)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SafeHome | Adoption Error</title>

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: Arial, sans-serif;
            }

            body {
                background: #eaf5ee;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .message-box {
                background: white;
                max-width: 500px;
                width: 100%;
                padding: 35px;
                border-radius: 14px;
                text-align: center;
                box-shadow: 0 5px 18px rgba(0,0,0,.06);
            }

            h2 {
                color: #a33333;
                margin-bottom: 15px;
            }

            p {
                color: #617568;
                line-height: 1.6;
            }

            a {
                display: inline-block;
                margin-top: 22px;
                padding: 12px 22px;
                background: #176b4a;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: bold;
            }

            a:hover {
                background: #104d35;
            }
        </style>
    </head>

    <body>

        <div class="message-box">
            <h2>Unable to Submit Request</h2>

            <p>
                <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
            </p>

            <a href="javascript:history.back()">Go Back</a>
        </div>

    </body>
    </html>
    <?php

    exit;
}

/*
    Validate form data.
*/
if (
    $petId <= 0 ||
    $applicantName === "" ||
    $applicantEmail === "" ||
    $phone === "" ||
    $address === "" ||
    $reason === ""
) {
    showError("Please complete all required fields.");
}

if (!filter_var($applicantEmail, FILTER_VALIDATE_EMAIL)) {
    showError("Please enter a valid email address.");
}

if (strlen($applicantName) > 100) {
    showError("Applicant name is too long.");
}

if (strlen($applicantEmail) > 150) {
    showError("Email address is too long.");
}

if (strlen($phone) > 20) {
    showError("Phone number is too long.");
}

if (strlen($address) > 65535 || strlen($reason) > 65535) {
    showError("The submitted information is too long.");
}

/*
    Start database transaction.
*/
$conn->begin_transaction();

try {

    /*
        Check whether the selected pet is still available.
    */
    $petSql = "SELECT pet_id, status
               FROM Pets
               WHERE pet_id = ?
               FOR UPDATE";

    $petStmt = $conn->prepare($petSql);

    if (!$petStmt) {
        throw new Exception("Unable to check pet details.");
    }

    $petStmt->bind_param("i", $petId);
    $petStmt->execute();

    $petResult = $petStmt->get_result();
    $pet = $petResult->fetch_assoc();

    $petStmt->close();

    if (!$pet) {
        throw new Exception("The selected pet does not exist.");
    }

    if ($pet["status"] !== "Available") {
        throw new Exception("Sorry, this pet is no longer available.");
    }

    /*
        Insert adoption request into adoption_requests table.
    */
    $requestStatus = "Pending";

    $sql = "INSERT INTO adoption_requests
            (
                user_id,
                pet_id,
                applicant_name,
                applicant_email,
                phone,
                address,
                reason,
                request_status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("Unable to prepare adoption request.");
    }

    $stmt->bind_param(
        "iissssss",
        $userId,
        $petId,
        $applicantName,
        $applicantEmail,
        $phone,
        $address,
        $reason,
        $requestStatus
    );

    if (!$stmt->execute()) {
        throw new Exception("Unable to save your adoption request.");
    }

    /*
        Get newly created request ID.
    */
    $requestId = $conn->insert_id;

    $stmt->close();

    /*
        Save all database changes.
    */
    $conn->commit();

    unset($_SESSION["csrf_token"]);

    /*
        Redirect to adoption details page.
    */
    header("Location: ../../Member-1-User-Management/login.php");
    exit;

} catch (Exception $e) {

    /*
        Cancel database changes if an error occurs.
    */
    $conn->rollback();

    showError($e->getMessage());
}
?>
