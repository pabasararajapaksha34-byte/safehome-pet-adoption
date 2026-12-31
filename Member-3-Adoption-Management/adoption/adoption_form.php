
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Check logged-in user
$isLoggedIn = isset($_SESSION["user_id"]);

$userName = $_SESSION["full_name"] ?? $_SESSION["name"] ?? "";
$userEmail = $_SESSION["email"] ?? "";

// Get selected pet ID from URL
$selectedPetId = isset($_GET["pet_id"]) ? (int)$_GET["pet_id"] : 0;

// Get available pets
$sql = "SELECT pet_id, name, species, breed, age, gender
        FROM Pets
        WHERE status = 'Available'
        ORDER BY pet_id DESC";

$result = $conn->query($sql);

$pets = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pets[] = $row;
    }
}

// Check whether selected pet is available
$selectedPetExists = false;

foreach ($pets as $pet) {
    if ((int)$pet["pet_id"] === $selectedPetId) {
        $selectedPetExists = true;
        break;
    }
}

if (!$selectedPetExists) {
    $selectedPetId = 0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SafeHome | Adoption Application</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Sticky Footer Layout */
        body {
            background: #eaf5ee;
            color: #234b38;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            font-size: 15px;
        }

        nav ul a:hover {
            color: #b9efd0;
        }

        .page-heading {
            text-align: center;
            padding: 45px 20px 25px;
        }

        .page-heading h1 {
            color: #176b4a;
            font-size: 36px;
            margin-bottom: 12px;
        }

        .page-heading p {
            color: #617568;
            font-size: 16px;
            line-height: 1.6;
        }

        .form-container {
            width: 90%;
            max-width: 750px;
            margin: 15px auto 60px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 5px 22px rgba(0, 0, 0, 0.07);
        }

        .form-container h2 {
            color: #176b4a;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .form-description {
            color: #718176;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            color: #315b43;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbded0;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            background: #fbfdfb;
            color: #304b3a;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #176b4a;
            box-shadow: 0 0 0 3px rgba(23, 107, 74, 0.10);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .required {
            color: #d9534f;
        }

        .help-text {
            display: block;
            color: #829087;
            font-size: 13px;
            margin-top: 7px;
        }

        .info-box {
            background: #eaf5ee;
            border-left: 4px solid #176b4a;
            padding: 15px;
            border-radius: 7px;
            margin-bottom: 25px;
            color: #456451;
            line-height: 1.6;
            font-size: 14px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 14px 25px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            transition: 0.3s;
        }

        .btn-submit {
            background: #176b4a;
            color: white;
            flex: 1;
        }

        .btn-submit:hover {
            background: #104d35;
        }

        .btn-cancel {
            background: #edf3ee;
            color: #315b43;
        }

        .btn-cancel:hover {
            background: #dce9df;
        }

        .message {
            background: #fff4e5;
            color: #815b20;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #65766b;
            line-height: 1.7;
        }

        footer {
            background: #176b4a;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: auto;
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
            }

            nav ul {
                justify-content: center;
                gap: 15px;
            }

            .page-heading h1 {
                font-size: 28px;
            }

            .form-container {
                padding: 25px 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn-submit,
            .btn-cancel {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->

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

            <li><a href="../../index.php">SafeHome Home</a></li>

            <?php if ($isLoggedIn): ?>
                <li>
                    <a href="my_requests.php">My Requests</a>
                </li>
            <?php else: ?>
                <li>
                    <a href="../../Member-1-User-Management/login.php">Login</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>


    <!-- Page Heading -->

    <section class="page-heading">

        <h1>Adoption Application 🐾</h1>

        <p>
            Take the first step towards giving a lovely pet
            a safe and loving home.
        </p>

    </section>


    <!-- Adoption Form -->

    <div class="form-container">

        <h2>Pet Adoption Form</h2>

        <p class="form-description">
            Please complete the form below with your details.
            Our team will review your application.
        </p>

        <?php if (!$isLoggedIn): ?>

            <div class="message">
                Please log in before submitting an adoption application.
                Your account information is required to process your request.
            </div>

            <div class="button-group">

                <a href="../../Member-1-User-Management/login.php" class="btn btn-submit">
                    Login to Continue
                </a>

                <a href="available_pets.php" class="btn btn-cancel">
                    Back to Pets
                </a>

            </div>

        <?php elseif (count($pets) === 0): ?>

            <div class="empty-message">

                <h3>No Available Pets</h3>

                <p>
                    There are currently no pets available for adoption.
                    Please check again later.
                </p>

                <br>

                <a href="available_pets.php" class="btn btn-submit">
                    Back to Available Pets
                </a>

            </div>

        <?php else: ?>

            <div class="info-box">
                <strong>Important:</strong>
                Please provide accurate information.
                Your application will be sent to the adoption
                management team for review.
            </div>

            <!-- JavaScript connected form -->
            <form id="adoptionForm" action="submit_adoption.php" method="POST">

            <input
    type="hidden"
    name="csrf_token"
    value="<?php
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }
        echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8");
    ?>"
>

                <!-- Select Pet -->

                <div class="form-group">

                    <label for="pet_id">
                        Select Pet <span class="required">*</span>
                    </label>

                    <select name="pet_id" id="pet_id" required>

                        <option value="">
                            -- Select a Pet --
                        </option>

                        <?php foreach ($pets as $pet): ?>

                            <option
                                value="<?php echo (int)$pet["pet_id"]; ?>"
                                <?php
                                echo ((int)$pet["pet_id"] === $selectedPetId)
                                    ? "selected"
                                    : "";
                                ?>
                            >
                                <?php echo htmlspecialchars($pet["name"]); ?>
                                -
                                <?php echo htmlspecialchars($pet["species"]); ?>
                                (ID: <?php echo (int)$pet["pet_id"]; ?>)
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small class="help-text">
                        Select the pet you wish to adopt.
                    </small>

                </div>


                <!-- Applicant Name -->

                <div class="form-group">

                    <label for="applicant_name">
                        Applicant Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="applicant_name"
                        name="applicant_name"
                        value="<?php echo htmlspecialchars($userName); ?>"
                        placeholder="Enter your full name"
                        maxlength="100"
                        required
                    >

                </div>


                <!-- Email -->

                <div class="form-group">

                    <label for="applicant_email">
                        Email Address <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        id="applicant_email"
                        name="applicant_email"
                        value="<?php echo htmlspecialchars($userEmail); ?>"
                        placeholder="Enter your email address"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- Phone -->

                <div class="form-group">

                    <label for="phone">
                        Phone Number <span class="required">*</span>
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter your phone number"
                        maxlength="20"
                        required
                    >

                </div>


                <!-- Address -->

                <div class="form-group">

                    <label for="address">
                        Home Address <span class="required">*</span>
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Enter your complete home address"
                        required
                    ></textarea>

                </div>


                <!-- Adoption Reason -->

                <div class="form-group">

                    <label for="reason">
                        Why do you want to adopt this pet?
                        <span class="required">*</span>
                    </label>

                    <textarea
                        id="reason"
                        name="reason"
                        placeholder="Tell us why you want to adopt this pet and how you will take care of it..."
                        required
                    ></textarea>

                    <!-- Character counter for JavaScript -->
                    <small id="reasonCounter" class="help-text">
                        0 characters
                    </small>

                </div>


                <!-- Buttons -->

                <div class="button-group">

                    <button
                        type="submit"
                        class="btn btn-submit"
                    >
                        Submit Application
                    </button>

                    <a
                        href="available_pets.php"
                        class="btn btn-cancel"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </div>


    <!-- Footer -->

    <footer>
        <p>
            © 2026 SafeHome Pet Adoption System.
            All Rights Reserved.
        </p>
    </footer>


    <!-- Connect adoption.js -->
    <script src="adoption.js"></script>

</body>
</html>



