<?php
include 'db.php';

// Get selected category
$species = $_GET['species'] ?? 'All';

$allowed_species = ['Dog', 'Cat', 'Rabbit', 'Bird', 'Fish'];

if ($species == 'All') {

    $sql = "SELECT * FROM Pets WHERE status = 'Available'";
    $result = $conn->query($sql);

} elseif (in_array($species, $allowed_species)) {

    $sql = "SELECT * FROM Pets
            WHERE status = 'Available' AND species = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $species);
    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $species = 'All';

    $sql = "SELECT * FROM Pets WHERE status = 'Available'";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome - Available Pets</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f8f5;
    color: #333;
}

/* Header */

header {
    background: #245c46;
    color: white;
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.logo {
    font-size: 28px;
    font-weight: bold;
}

.logo span {
    color: #c5e8d3;
}

nav a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
    font-weight: bold;
}

/* Hero Section */

.hero {
    background: linear-gradient(135deg, #245c46, #43866a);
    color: white;
    text-align: center;
    padding: 65px 20px;
}

.hero h1 {
    font-size: 38px;
    margin-bottom: 15px;
}

.hero p {
    font-size: 17px;
    line-height: 1.6;
}

/* Main Section */

.main {
    width: 90%;
    max-width: 1200px;
    margin: 45px auto;
}

.section-title {
    text-align: center;
    color: #245c46;
    font-size: 30px;
    margin-bottom: 12px;
}

.subtitle {
    text-align: center;
    color: #777;
    margin-bottom: 30px;
}

/* Categories */

.categories {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 40px;
}

.categories a {
    text-decoration: none;
    background: white;
    color: #245c46;
    border: 2px solid #245c46;
    padding: 11px 22px;
    border-radius: 25px;
    font-weight: bold;
    transition: 0.3s;
}

.categories a:hover,
.categories a.active {
    background: #245c46;
    color: white;
}

/* Pet Cards */

.pet-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}

.pet-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.pet-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 22px rgba(0,0,0,0.15);
}

.pet-card img {
    width: 100%;
    height: 230px;
    object-fit: contain;
    background: #f1f6f2;
    padding: 10px;
}

.pet-info {
    padding: 20px;
}

.pet-info h3 {
    color: #245c46;
    font-size: 23px;
    margin-bottom: 12px;
}

.pet-info p {
    margin-bottom: 9px;
    color: #555;
    font-size: 15px;
}

.status {
    display: inline-block;
    background: #d9f3e2;
    color: #237343;
    padding: 6px 13px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
    margin-top: 5px;
}

/* Details Button */

.details-btn {
    display: block;
    text-align: center;
    background: #245c46;
    color: white;
    padding: 12px;
    text-decoration: none;
    border-radius: 8px;
    margin-top: 18px;
    font-weight: bold;
}

.details-btn:hover {
    background: #173d2e;
}

/* No Pets */

.no-pets {
    grid-column: 1 / -1;
    text-align: center;
    background: white;
    padding: 50px 20px;
    border-radius: 15px;
    color: #777;
}

.no-pets h3 {
    color: #245c46;
    margin-bottom: 10px;
}

/* Footer */

footer {
    background: #245c46;
    color: white;
    text-align: center;
    padding: 25px;
    margin-top: 60px;
}

/* Responsive Design */

@media (max-width: 900px) {
    .pet-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {

    header {
        justify-content: center;
        gap: 15px;
    }

    nav a {
        margin: 0 8px;
    }

    .hero h1 {
        font-size: 28px;
    }

    .pet-grid {
        grid-template-columns: 1fr;
    }

}

</style>

</head>

<body>

<!-- Header -->

<header>

    <div class="logo">
        Safe<span>Home</span> 🐾
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="customer_pets.php">Available Pets</a>
    </nav>

</header>


<!-- Hero Section -->

<section class="hero">

    <h1>Find Your Perfect Companion 🐾</h1>

    <p>
        Every pet deserves a loving home.<br>
        Explore our adorable pets and find your new best friend.
    </p>

</section>


<!-- Main Content -->

<div class="main">

    <h2 class="section-title">Our Lovely Pets</h2>

    <p class="subtitle">
        Choose a category and discover your perfect companion.
    </p>


    <!-- Categories -->

    <div class="categories">

        <a href="customer_pets.php?species=All"
        class="<?php echo $species == 'All' ? 'active' : ''; ?>">
            All Pets
        </a>

        <a href="customer_pets.php?species=Dog"
        class="<?php echo $species == 'Dog' ? 'active' : ''; ?>">
            🐶 Dogs
        </a>

        <a href="customer_pets.php?species=Cat"
        class="<?php echo $species == 'Cat' ? 'active' : ''; ?>">
            🐱 Cats
        </a>

        <a href="customer_pets.php?species=Rabbit"
        class="<?php echo $species == 'Rabbit' ? 'active' : ''; ?>">
            🐰 Rabbits
        </a>

        <a href="customer_pets.php?species=Bird"
        class="<?php echo $species == 'Bird' ? 'active' : ''; ?>">
            🐦 Birds
        </a>

        <a href="customer_pets.php?species=Fish"
        class="<?php echo $species == 'Fish' ? 'active' : ''; ?>">
            🐠 Fish
        </a>

    </div>


    <!-- Pet Cards -->

    <div class="pet-grid">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($pet = $result->fetch_assoc()): ?>

                <div class="pet-card">

                    <img
                    src="images/<?php echo htmlspecialchars($pet['image']); ?>"
                    alt="<?php echo htmlspecialchars($pet['name']); ?>"
                    >

                    <div class="pet-info">

                        <h3>
                            <?php echo htmlspecialchars($pet['name']); ?>
                        </h3>

                        <p>
                            <b>Species:</b>
                            <?php echo htmlspecialchars($pet['species']); ?>
                        </p>

                        <p>
                            <b>Breed:</b>
                            <?php echo htmlspecialchars($pet['breed']); ?>
                        </p>

                        <p>
                            <b>Age:</b>
                            <?php echo htmlspecialchars($pet['age']); ?>
                        </p>

                        <p>
                            <b>Gender:</b>
                            <?php echo htmlspecialchars($pet['gender']); ?>
                        </p>

                        <span class="status">
                            Available
                        </span>

                        <a
                        href="pet_details.php?pet_id=<?php echo $pet['pet_id']; ?>"
                        class="details-btn">

                            View Details

                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="no-pets">

                <h3>No Pets Available!</h3>

                <p>
                    There are currently no pets in this category.
                    Please check another category.
                </p>

            </div>

        <?php endif; ?>

    </div>

    <a href="index.php" style="display:inline-block; background:#245c3a; color:white; padding:12px 22px; text-decoration:none; border-radius:7px; margin:20px;">
    ← Back to Home
    </a>


</div>


<!-- Footer -->

<footer>

    <p>©️ 2026 SafeHome Pet Adoption System</p>

    <p>Give Every Pet a Loving Home ❤️</p>

</footer>

</body>
</html>