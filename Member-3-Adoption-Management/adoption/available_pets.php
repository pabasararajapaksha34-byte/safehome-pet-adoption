
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

$isLoggedIn = isset($_SESSION["user_id"]);

$sql = "SELECT pet_id, name, species, breed, age, gender, description, image, status
        FROM Pets
        WHERE status = 'Available'
        ORDER BY pet_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Unable to load pets. Please check the database connection.");
}

$pets = [];
while ($row = $result->fetch_assoc()) {
    $pets[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SafeHome | Available Pets</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#eaf5ee;color:#234b38}
nav{background:#176b4a;padding:18px 7%;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px}
.logo{color:white;font-size:25px;font-weight:bold;text-decoration:none}
nav ul{display:flex;list-style:none;gap:25px;flex-wrap:wrap}
nav ul a{color:white;text-decoration:none;font-size:15px}
nav ul a:hover{color:#b9efd0}
.heading{text-align:center;padding:50px 20px 30px}
.heading h1{color:#176b4a;font-size:36px;margin-bottom:12px}
.heading p{color:#617568;line-height:1.6}
.pet-count{display:inline-block;background:#d3eadb;color:#176b4a;padding:9px 18px;border-radius:20px;margin-top:18px;font-weight:bold}
.pet-container{width:86%;max-width:1200px;margin:20px auto 60px;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:28px}
.pet-card{background:white;border-radius:16px;overflow:hidden;box-shadow:0 5px 18px rgba(0,0,0,.07);transition:.3s}
.pet-card:hover{transform:translateY(-5px);box-shadow:0 9px 22px rgba(0,0,0,.1)}
.pet-image{height:190px;background:#dceee2;display:flex;align-items:center;justify-content:center;font-size:85px}
.pet-info{padding:23px}
.pet-info h2{color:#176b4a;font-size:23px;margin-bottom:12px}
.pet-meta{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:15px}
.tag{background:#eaf5ee;color:#176b4a;padding:7px 11px;border-radius:20px;font-size:13px}
.pet-info p{color:#65766b;line-height:1.6;min-height:52px;margin-bottom:18px}
.btn{display:block;text-align:center;background:#176b4a;color:white;text-decoration:none;padding:13px;border-radius:8px;font-weight:bold;transition:.3s}
.btn:hover{background:#104d35}
.empty{grid-column:1/-1;background:white;padding:45px;text-align:center;border-radius:15px;color:#617568;line-height:1.8}
.empty h2{color:#176b4a;margin-bottom:12px}
footer{background:#176b4a;color:white;text-align:center;padding:22px}
@media(max-width:600px){nav{flex-direction:column}nav ul{justify-content:center;gap:15px}.heading h1{font-size:29px}}
</style>
</head>

<body>

<nav>
    <a href="adoption_home.php" class="logo">SafeHome 🐾</a>

    <ul>

    <li><a href="../../index.php">SafeHome Home</a></li>
    <li><a href="adoption_home.php">Home</a></li>
    <li><a href="available_pets.php">Available Pets</a></li>

        <?php if ($isLoggedIn): ?>
            <li><a href="my_requests.php">My Requests</a></li>
        <?php endif; ?>

        <?php if (!$isLoggedIn): ?>
            <li>
    <a href="../../Member-1-User-Management/login.php">Login</a>
</li>
        <?php endif; ?>
    </ul>
</nav>

<section class="heading">
    <h1>Meet Your New Best Friend 🐾</h1>
    <p>Explore our lovely pets and find the perfect companion for your family.</p>

    <div class="pet-count">
        <?php echo count($pets); ?> Pets Available
    </div>
</section>

<div class="pet-container">

<?php if (count($pets) > 0): ?>

    <?php foreach ($pets as $pet): ?>

        <?php
        $species = strtolower($pet["species"]);
        $emoji = "🐾";

        if (strpos($species, "dog") !== false) {
            $emoji = "🐶";
        } elseif (strpos($species, "cat") !== false) {
            $emoji = "🐱";
        } elseif (strpos($species, "rabbit") !== false) {
            $emoji = "🐰";
        } elseif (strpos($species, "bird") !== false) {
            $emoji = "🐦";
        }
        ?>

        <div class="pet-card">

            <div class="pet-image">
                <?php echo $emoji; ?>
            </div>

            <div class="pet-info">

                <h2><?php echo htmlspecialchars($pet["name"], ENT_QUOTES, 'UTF-8'); ?></h2>

                <div class="pet-meta">
                    <span class="tag">
                        <?php echo htmlspecialchars($pet["species"]); ?>
                    </span>

                    <span class="tag">
                        <?php echo htmlspecialchars($pet["breed"] ?? "", ENT_QUOTES, 'UTF-8'); ?>
                    </span>

                    <span class="tag">
                        <?php echo (int)$pet["age"]; ?> Months
                    </span>

                    <span class="tag">
                        <?php echo htmlspecialchars($pet["gender"]); ?>
                    </span>
                </div>

                <p>
                    <?php
                    $description = trim($pet["description"] ?? "");
                    echo htmlspecialchars(
                        $description !== "" ? $description : "A lovely pet waiting for a caring home."
                    );
                    ?>
                </p>

                <a class="btn"
                   href="adoption_form.php?pet_id=<?php echo (int)$pet["pet_id"]; ?>">
                    Adopt Now
                </a>

            </div>
        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="empty">
        <h2>No Pets Available Right Now</h2>
        <p>Please visit us again later to meet our lovely pets.</p>
    </div>

<?php endif; ?>

</div>

<footer>
    <p>© 2026 SafeHome Pet Adoption System. All Rights Reserved.</p>
</footer>

</body>
</html>


