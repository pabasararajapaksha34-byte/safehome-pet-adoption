<?php
include 'db.php';

$sql = "SELECT * FROM Pets WHERE status = 'Available' ORDER BY pet_id DESC";
$result = $conn->query($sql);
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
    font-family: Arial, sans-serif;
}

body {
    background: #f4f8f4;
    color: #333;
}

header {
    background: #245c3a;
    color: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 {
    font-size: 28px;
}

.home-btn {
    background: white;
    color: #245c3a;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

.hero {
    text-align: center;
    padding: 45px 15px;
    background: #e1f0e3;
}

.hero h2 {
    color: #245c3a;
    font-size: 32px;
    margin-bottom: 12px;
}

.hero p {
    color: #555;
    font-size: 16px;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
}

.search-box {
    text-align: center;
    margin-bottom: 25px;
}

.search-box input {
    width: 100%;
    max-width: 450px;
    padding: 13px;
    border: 1px solid #ccc;
    border-radius: 7px;
    font-size: 16px;
}

.categories {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 30px;
}

.category-btn {
    padding: 11px 20px;
    border: none;
    background: white;
    color: #245c3a;
    border-radius: 25px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.category-btn:hover,
.category-btn.active {
    background: #245c3a;
    color: white;
}

.pet-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

@media (max-width: 900px) {
    .pet-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .pet-grid {
        grid-template-columns: 1fr;
    }
}

.pet-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.pet-card:hover {
    transform: translateY(-5px);
}

.pet-card img {
    width: 100%;
    height: 220px;
    object-fit: contain;
    background: #f5f5f5;
}

.pet-info {
    padding: 20px;
}

.pet-info h3 {
    color: #245c3a;
    margin-bottom: 10px;
    font-size: 22px;
}

.pet-info p {
    margin: 7px 0;
    color: #555;
}

.view-btn {
    display: block;
    text-align: center;
    background: #245c3a;
    color: white;
    padding: 11px;
    margin-top: 15px;
    text-decoration: none;
    border-radius: 6px;
}

.view-btn:hover {
    background: #174329;
}

.no-pets {
    text-align: center;
    grid-column: 1 / -1;
    padding: 40px;
    color: #777;
    font-size: 18px;
}

footer {
    text-align: center;
    background: #245c3a;
    color: white;
    padding: 20px;
    margin-top: 50px;
}

@media(max-width: 600px) {
    header {
        flex-direction: column;
        gap: 15px;
    }

    .hero h2 {
        font-size: 25px;
    }
}

.back-home-btn {
    display: inline-block;
    background: #245c3a;
    color: white;
    padding: 12px 22px;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
}

.back-home-btn:hover {
    background: #245c3a;
}
</style>
</head>

<body>

<header>
    <h1>🐾 SafeHome</h1>
</header>

<section class="hero">
    <h2>Find Your forever Best Friend</h2>
    <p>Give a loving home to a pet waiting for adoption.</p>
</section>

<div class="container">

    <div class="search-box">
        <input
            type="text"
            id="searchInput"
            placeholder="🔍 Search pets by name, breed or species..."
            onkeyup="filterPets()"
        >
    </div>

    <div class="categories">

        <button class="category-btn active" onclick="filterCategory('all', this)">
            All Pets
        </button>

        <button class="category-btn" onclick="filterCategory('dog', this)">
            🐶 Dogs
        </button>

        <button class="category-btn" onclick="filterCategory('cat', this)">
            🐱 Cats
        </button>

        <button class="category-btn" onclick="filterCategory('rabbit', this)">
            🐰 Rabbits
        </button>

        <button class="category-btn" onclick="filterCategory('bird', this)">
            🐦 Birds
        </button>

        <button class="category-btn" onclick="filterCategory('fish', this)">
            🐠 Fish
        </button>

        <button class="category-btn" onclick="filterCategory('other', this)">
    🐾 Other
</button>

    </div>

    <div class="pet-grid" id="petGrid">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($pet = $result->fetch_assoc()): ?>

                <div class="pet-card"
                     data-species="<?php echo strtolower(htmlspecialchars($pet['species'])); ?>"
                     data-search="<?php echo strtolower(htmlspecialchars($pet['name'] . ' ' . $pet['species'] . ' ' . $pet['breed'])); ?>">

                    <img
    src="<?= !empty($pet['image'])
        ? 'images/' . rawurlencode(basename($pet['image']))
        : 'images/no-image.png' ?>"
    alt="<?= htmlspecialchars($pet['name'], ENT_QUOTES, 'UTF-8') ?>"
    onerror="this.onerror=null; this.src='images/no-image.png';"
>

                    <div class="pet-info">

                        <h3><?php echo htmlspecialchars($pet['name']); ?></h3>

                        <p><strong>Species:</strong>
                            <?php echo htmlspecialchars($pet['species']); ?>
                        </p>

                        <p><strong>Breed:</strong>
                            <?php echo htmlspecialchars($pet['breed']); ?>
                        </p>

                        <p><strong>Age:</strong>
                            <?php echo htmlspecialchars($pet['age']); ?> Months
                        </p>

                        <p><strong>Gender:</strong>
                            <?php echo htmlspecialchars($pet['gender']); ?>
                        </p>

                        <a href="pet_details.php?pet_id=<?php echo $pet['pet_id']; ?>"
                           class="view-btn">
                            View Details
                        </a>

                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="no-pets">
                No pets are currently available for adoption.
            </div>

        <?php endif; ?>

    </div>

    <br>
    <div style="margin-bottom: 25px;">
        <a href="../index.php" class="back-home-btn">
            ⬅ Back to Home
        </a>
    </div>
</div>

<footer>
    <p>©️ 2026 SafeHome Pet Adoption System. All Rights Reserved.</p>
</footer>

<script>

let selectedCategory = "all";

function filterCategory(category, button) {

    selectedCategory = category;

    document.querySelectorAll(".category-btn").forEach(btn => {
        btn.classList.remove("active");
    });

    button.classList.add("active");

    filterPets();
}

function filterPets() {

    let searchValue = document.getElementById("searchInput").value.toLowerCase();

    let pets = document.querySelectorAll(".pet-card");

    let visibleCount = 0;

    pets.forEach(pet => {

        let species = pet.dataset.species;
        let searchText = pet.dataset.search;

        let categoryMatch =
            selectedCategory === "all" ||
            species.includes(selectedCategory);

        let searchMatch = searchText.includes(searchValue);

        if (categoryMatch && searchMatch) {
            pet.style.display = "block";
            visibleCount++;
        } else {
            pet.style.display = "none";
        }

    });

    let oldMessage = document.getElementById("noResults");

    if (oldMessage) {
        oldMessage.remove();
    }

    if (visibleCount === 0) {

        let message = document.createElement("div");

        message.id = "noResults";
        message.className = "no-pets";
        message.textContent = "No matching pets found.";

        document.getElementById("petGrid").appendChild(message);
    }
}

</script>

</body>
</html>