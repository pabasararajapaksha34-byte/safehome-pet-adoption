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

$species = trim($_GET["species"] ?? "All");

$allowed = ["All", "Dog", "Cat", "Rabbit", "Bird", "Fish", "Other"];

if (!in_array($species, $allowed, true)) {
    $species = "All";
}

if ($species === "All") {

    $sql = "SELECT * FROM Pets ORDER BY pet_id DESC";
    $result = $conn->query($sql);

} else {

    $sql = "SELECT * FROM Pets WHERE species = ? ORDER BY pet_id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $species);
    $stmt->execute();

    $result = $stmt->get_result();
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>SafeHome - Available Pets</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f3f7f4;
        margin: 0;
    }
    header {
        background-color: #245c46;
        color: white;
        text-align: center;
        padding: 30px;
    }
    header h1 {
        font-size: 35px;
    }
    .filters {
        text-align: center;
        margin: 30px;
    }
    .filters a {
        display: inline-block;
        background-color: #dcebe2;
        color: #245c46;
        padding: 12px 22px;
        margin: 5px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
    }
    .filters a:hover {
        background-color: #245c46;
        color: white;
    }
    .pet-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        width: 90%;
        margin: auto;
    }
    .pet-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(0,0,0,0.12);
        text-align: center;
        padding-bottom: 20px;
        transition: transform 0.3s ease;
    }
    .pet-card:hover {
        transform: translateY(-8px);
    }
    .pet-card img {
        width: 100%;
        height: 250px;
        object-fit: contain;
        background: #f3f7f4;
    }
    .pet-card h2 {
        color: #286b52;
        font-size: 25px;
        margin-top: 18px;
    }
    .pet-card p {
        color: #555;
        padding: 0 10px;
    }
    .pet-card a,
    .pet-card button {
        display: inline-block;
        padding: 11px 22px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        margin: 5px;
    }
    .pet-card a {
        background-color: #286b52;
        color: white;
    }
    .pet-card button {
        background-color: #e76f51;
        color: white;
    }
    .pet-card a:hover {
        background-color: #194c39;
    }
    .pet-card button:hover {
        background-color: #c44536;
    }
    .pet-card form {
        display: inline-block;
    }
    /* Back to Dashboard Button */
    .back-dashboard {
        text-align: center;
        margin: 40px 0 30px;
    }
    .back-dashboard a {
        display: inline-block;
        background-color: #185d44;
        color: white;
        padding: 13px 25px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        font-size: 15px;
    }
    .back-dashboard a:hover {
        background-color: #194c39;
    }
    @media (max-width: 750px) {
        .pet-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 500px) {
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
    <p>Give a Loving Home to a Pet</p>
</header>
<div class="filters">
<a href="available_pets.php">All Pets</a>
<a href="available_pets.php?species=Dog">🐶 Dogs</a>
<a href="available_pets.php?species=Cat">🐱 Cats</a>
<a href="available_pets.php?species=Rabbit">🐰 Rabbits</a>
<a href="available_pets.php?species=Bird">🐦 Birds</a>
<a href="available_pets.php?species=Fish">🐠 Fish</a>
<a href="available_pets.php?species=Other">🐾 Other</a>
</div>
<h2 style="text-align:center; color:#245c46;">
    <?php echo htmlspecialchars($species == 'All' ? 'Our Lovely Pets' : $species . 's'); ?>
</h2>
<div class="pet-container">
<?php if ($result && $result->num_rows > 0): ?>
<?php while ($pet = $result->fetch_assoc()): ?>
    <div class="pet-card">
        <?php if (!empty($pet['image'])): ?>
            <img src="images/<?php echo htmlspecialchars($pet['image']); ?>"
                 alt="<?php echo htmlspecialchars($pet['name']); ?>">
        <?php endif; ?>
        <h2><?php echo htmlspecialchars($pet['name']); ?></h2>
        <p><b>Species:</b>
            <?php echo htmlspecialchars($pet['species']); ?>
        </p>
        <p><b>Breed:</b>
            <?php echo htmlspecialchars($pet['breed']); ?>
        </p>
        <p><b>Age:</b>
            <?php echo htmlspecialchars((string)$pet['age']); ?> months
        </p>
        <p><b>Gender:</b>
            <?php echo htmlspecialchars($pet['gender']); ?>
        </p>
        <p><?php echo htmlspecialchars($pet['description']); ?></p>
        <p>
            <span class="status">
                <?php echo htmlspecialchars($pet['status']); ?>
            </span>
        </p>
        <a href="update_pet.php?pet_id=<?php echo $pet['pet_id']; ?>">
            Update
        </a>
        <form action="delete_pet.php" method="POST"
              onsubmit="return confirm('Are you sure?');">
            <input type="hidden" name="pet_id"
                   value="<?php echo $pet['pet_id']; ?>">
                   <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>"
>
            <button type="submit" name="delete">
                Delete
            </button>
        </form>
    </div>
<?php endwhile; ?>
<?php else: ?>
<p style="text-align:center;">No pets found.</p>
<?php endif; ?>
</div>
<div class="back-dashboard">
    <a href="pet_dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>