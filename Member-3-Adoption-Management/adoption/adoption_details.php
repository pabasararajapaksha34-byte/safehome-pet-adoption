<?php
session_start();

require_once __DIR__ . "/../config/database.php";

/*
    Check whether the user is logged in.
*/
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];

/*
    Get request ID from URL.
*/
$requestId = isset($_GET["request_id"])
    ? (int) $_GET["request_id"]
    : 0;

if ($requestId <= 0) {
    http_response_code(400);
    exit("Invalid adoption request ID.");
}

/*
    Get adoption request and pet details.

    A user can view only their own adoption request.
*/
$sql = "SELECT
            ar.request_id,
            ar.applicant_name,
            ar.applicant_email,
            ar.phone,
            ar.address,
            ar.reason,
            ar.request_status,
            ar.request_date,

            p.pet_id,
            p.name AS pet_name,
            p.species,
            p.breed,
            p.age,
            p.gender,
            p.description,
            p.image,
            p.status AS pet_status

        FROM adoption_requests ar

        INNER JOIN Pets p
            ON ar.pet_id = p.pet_id

        WHERE ar.request_id = ?
        AND ar.user_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Unable to load adoption details.");
}

$stmt->bind_param("ii", $requestId, $userId);
$stmt->execute();

$result = $stmt->get_result();
$request = $result->fetch_assoc();

$stmt->close();

/*
    Check whether the request exists.
*/
if (!$request) {
    http_response_code(404);
    exit("Adoption request not found.");
}

/*
    Set status CSS class.
*/
$statusClass = "pending";

if ($request["request_status"] === "Approved") {
    $statusClass = "approved";
} elseif ($request["request_status"] === "Rejected") {
    $statusClass = "rejected";
}

/*
    Select an emoji according to pet species.
*/
$petEmoji = "🐾";

$species = strtolower($request["species"]);

if ($species === "cat") {
    $petEmoji = "🐱";
} elseif ($species === "dog") {
    $petEmoji = "🐶";
} elseif ($species === "rabbit") {
    $petEmoji = "🐰";
} elseif ($species === "bird") {
    $petEmoji = "🐦";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome | Adoption Details</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #eaf5ee;
            color: #234b38;
        }

        nav {
            background: #176b4a;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav ul a {
            color: white;
            text-decoration: none;
        }

        nav ul a:hover {
            color: #b9efd0;
        }

        .heading {
            text-align: center;
            padding: 45px 20px 30px;
        }

        .heading h1 {
            font-size: 34px;
            color: #176b4a;
            margin-bottom: 12px;
        }

        .heading p {
            color: #617568;
            line-height: 1.6;
        }

        .container {
            width: 90%;
            max-width: 950px;
            margin: 15px auto 60px;
        }

        .details-card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 22px;
            box-shadow: 0 5px 18px rgba(0,0,0,.06);
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .card-heading h2 {
            color: #176b4a;
            font-size: 22px;
        }

        .status {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .pending {
            background: #fff1ce;
            color: #916400;
        }

        .approved {
            background: #d9f2e2;
            color: #176b4a;
        }

        .rejected {
            background: #fbe1e1;
            color: #a33333;
        }

        .pet-header {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #f5faf6;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .pet-emoji {
            width: 85px;
            height: 85px;
            background: #eaf5ee;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 48px;
            flex-shrink: 0;
        }

        .pet-info h3 {
            color: #176b4a;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .pet-info p {
            color: #617568;
            line-height: 1.6;
        }

        .section-title {
            color: #176b4a;
            font-size: 19px;
            margin-bottom: 15px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
        }

        .detail {
            background: #f5faf6;
            padding: 15px;
            border-radius: 8px;
        }

        .detail strong {
            display: block;
            color: #176b4a;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .detail span {
            color: #536b5d;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .reason {
            margin-top: 20px;
            background: #f5faf6;
            padding: 18px;
            border-radius: 8px;
            line-height: 1.7;
            color: #536b5d;
            overflow-wrap: anywhere;
        }

        .reason strong {
            display: block;
            color: #176b4a;
            margin-bottom: 8px;
        }

        .date {
            color: #849087;
            font-size: 13px;
            margin-top: 20px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            background: #176b4a;
            color: white;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: bold;
            transition: .3s;
        }

        .btn:hover {
            background: #104d35;
        }

        .btn-secondary {
            background: #dceee2;
            color: #176b4a;
        }

        .btn-secondary:hover {
            background: #c9e4d2;
        }

        footer {
            background: #176b4a;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media(max-width: 600px) {

            nav {
                flex-direction: column;
            }

            nav ul {
                justify-content: center;
                gap: 15px;
            }

            .heading h1 {
                font-size: 28px;
            }

            .details-card {
                padding: 20px;
            }

            .pet-header {
                flex-direction: column;
                text-align: center;
            }

        }

    </style>

</head>

<body>

<!-- NAVIGATION -->

<nav>

    <a href="adoption_home.php" class="logo">
        SafeHome 🐾
    </a>

    <ul>

        <li>
            <a href="adoption_home.php">Home</a>
        </li>

        <li>
            <a href="available_pets.php">Available Pets</a>
        </li>

        <li>
            <a href="my_requests.php">My Requests</a>
        </li>

    </ul>

</nav>


<!-- PAGE HEADING -->

<section class="heading">

    <h1>Adoption Request Details</h1>

    <p>
        View your adoption application and the details of your selected pet.
    </p>

</section>


<div class="container">

    <!-- REQUEST DETAILS CARD -->

    <div class="details-card">

        <div class="card-heading">

            <h2>
                Request #<?php echo (int)$request["request_id"]; ?>
            </h2>

            <span class="status <?php echo $statusClass; ?>">

                <?php
                echo htmlspecialchars($request["request_status"]);
                ?>

            </span>

        </div>


        <!-- PET INFORMATION -->

        <h3 class="section-title">
            Selected Pet
        </h3>

        <div class="pet-header">

            <div class="pet-emoji">
                <?php echo $petEmoji; ?>
            </div>

            <div class="pet-info">

                <h3>
                    <?php
                    echo htmlspecialchars($request["pet_name"]);
                    ?>
                </h3>

                <p>
                    <?php
                    echo htmlspecialchars($request["species"]);
                    ?>

                    <?php if (!empty($request["breed"])): ?>
                        |
                        <?php
                        echo htmlspecialchars($request["breed"]);
                        ?>
                    <?php endif; ?>
                </p>

                <p>
                    Pet Status:

                    <?php
                    echo htmlspecialchars($request["pet_status"]);
                    ?>
                </p>

            </div>

        </div>


        <!-- PET DETAILS -->

        <h3 class="section-title">
            Pet Information
        </h3>

        <div class="details-grid">

            <div class="detail">

                <strong>Pet Name</strong>

                <span>
                    <?php
                    echo htmlspecialchars($request["pet_name"]);
                    ?>
                </span>

            </div>


            <div class="detail">

                <strong>Species</strong>

                <span>
                    <?php
                    echo htmlspecialchars($request["species"]);
                    ?>
                </span>

            </div>


            <div class="detail">

                <strong>Breed</strong>

                <span>
                    <?php
                    echo htmlspecialchars($request["breed"] ?: "Not specified");
                    ?>
                </span>

            </div>


            <div class="detail">

                <strong>Age</strong>

                <span>
                    <?php
                    echo htmlspecialchars((string)$request["age"]);
                    ?>
                    years
                </span>

            </div>


            <div class="detail">

                <strong>Gender</strong>

                <span>
                    <?php
                    echo htmlspecialchars($request["gender"] ?: "Not specified");
                    ?>
                </span>

            </div>

        </div>


        <?php if (!empty($request["description"])): ?>

            <div class="reason">

                <strong>About This Pet</strong>

                <?php
                echo nl2br(htmlspecialchars($request["description"]));
                ?>

            </div>

        <?php endif; ?>


        <!-- APPLICANT DETAILS -->

        <h3 class="section-title" style="margin-top:30px;">

            Applicant Information

        </h3>

        <div class="details-grid">

            <div class="detail">

                <strong>Applicant Name</strong>

                <span>
                    <?php
                    echo htmlspecialchars($request["applicant_name"]);
                    ?>
                </span>

            </div>


            <div class="detail">

                <strong>Email Address</strong>

                <span>
                    <?php
                    echo htmlspecialchars($request["applicant_email"]);
                    ?>
                </span>

            </div>


            <div class="detail">

                <strong>Phone Number</strong>

                <span>
                    <?php
                    echo htmlspecialchars($request["phone"]);
                    ?>
                </span>

            </div>


            <div class="detail">

                <strong>Address</strong>

                <span>
                    <?php
                    echo nl2br(htmlspecialchars($request["address"]));
                    ?>
                </span>

            </div>

        </div>


        <!-- REASON FOR ADOPTION -->

        <div class="reason">

            <strong>Reason for Adoption</strong>

            <?php
            echo nl2br(htmlspecialchars($request["reason"]));
            ?>

        </div>


        <!-- REQUEST DATE -->

        <p class="date">

            Submitted Date:

            <?php
            echo htmlspecialchars($request["request_date"]);
            ?>

        </p>


        <!-- NAVIGATION BUTTONS -->

        <div class="button-group">

            <a href="my_requests.php" class="btn">
                My Requests
            </a>

            <a href="available_pets.php" class="btn btn-secondary">
                Explore More Pets
            </a>

        </div>

    </div>

</div>


<!-- FOOTER -->

<footer>

    <p>
        © 2026 SafeHome Pet Adoption System. All Rights Reserved.
    </p>

</footer>

</body>
</html>