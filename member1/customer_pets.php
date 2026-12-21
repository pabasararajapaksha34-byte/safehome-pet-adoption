<?php
include 'db.php';

$species = $_GET['species'] ?? 'All';

if ($species == 'All') {
    $sql = "SELECT * FROM Pets WHERE status = 'Available'";
    $result = $conn->query($sql);
} else {
    $sql = "SELECT * FROM Pets WHERE status = 'Available' AND species = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $species);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SafeHome - Find Your Pet</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f5f8f5;
    }

    header {
        background: #245c46;
        color: white;
        text-align: center;
        padding: 25px;
    }

    header h1 {
        font-size: 35px;
    }

    .filters {
        text-align: center;
        padding: 25px;
    }

    .filters a {
        display: inline-block;
        background: #dcebe2;
        color: #245c46;
        padding: 12px 22px;
        margin: 5px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
    }

    .filters a:hover {
        background: #245c46;
        color: white;
    }

    .pet-container {
        width: 90%;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .pet-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        text-align: center;
        padding-bottom: 20px;
    }

    .pet-card img {
        width: 100%;
        height: 230px;
        object-fit: contain;
        background: #eeeeee;
    }

    .pet-card h2 {
        color: #245c46;
    }

    .pet-card p {
        color: #555;
        padding: 0 12px;
    }

    .status {
        display: inline-block;
        background: #d8f3dc;
        color: #237a3b;
        padding: 7px 15px;
        border-radius: 20px;
        font-weight: bold;
    }

    footer {
        background: #245c46;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 40px;
    }

    @media(max-width: 750px) {
        .pet-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 500px) {
        .pet-container {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>

<body>

<header>
    <h1>SafeHome 🐾</h1>
    <h2>Find Your New Best Friend</h2>
    <p>Give a loving home to a pet in need.</p>
</header>

<div class="filters">

    <a href="customer_pets.php">All Pets</a>
    <a href="customer_pets.php?species=Dog">Dogs</a>
    <a href="customer_pets.php?species=Cat">Cats</a>
    <a href="customer_pets.php?species=Rabbit">Rabbits</a>
    <a href="customer_pets.php?species=Bird">Birds</a>

</div>

<h2 style="text-align:center;color:#245c46;">
    Our Lovely Pets
</h2>

<div class="pet-container">

<?php if ($result && $result->num_rows > 0): ?>

    <?php while ($pet = $result->fetch_assoc()): ?>

        <div class="pet-card">

            <?php if (!empty($pet['image'])): ?>
                <img
                    src="images/<?php echo htmlspecialchars($pet['image']); ?>"
                    alt="<?php echo htmlspecialchars($pet['name']); ?>"
                >
            <?php endif; ?>

            <h2><?php echo htmlspecialchars($pet['name']); ?></h2>

            <p><b>Species:</b>
                <?php echo htmlspecialchars($pet['species']); ?>
            </p>

            <p><b>Breed:</b>
                <?php echo htmlspecialchars($pet['breed']); ?>
            </p>

            <p><b>Age:</b>
                <?php echo htmlspecialchars($pet['age']); ?> Months
            </p>

            <p><b>Gender:</b>
                <?php echo htmlspecialchars($pet['gender']); ?>
            </p>

            <p>
                <?php echo htmlspecialchars($pet['description']); ?>
            </p>

            <span class="status">Available</span>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p>No available pets found.</p>

<?php endif; ?>

</div>

<footer>
    <p>©️ 2026 SafeHome Pet Adoption System</p>
</footer>

</body>
</html>