<?php
include 'db.php';
$result = null;
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM Pets
            WHERE name LIKE ?
            OR species LIKE ?
            OR breed LIKE ?";
    $stmt = $conn->prepare($sql);
    $keyword = "%" . $search . "%";
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Pets - SafeHome</title>
</head>
<body>
<h1>SafeHome</h1>
<h2>Search Pets</h2>
<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Enter pet name, species or breed"
        value="<?php echo htmlspecialchars($search); ?>"
        required
    >
    <button type="submit">Search</button>
</form>
<br>
<?php if ($result !== null): ?>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div>
                <h3>
                    <?php echo htmlspecialchars($row['name']); ?>
                </h3>
                <p>
                    Species:
                    <?php echo htmlspecialchars($row['species']); ?>
                </p>
                <p>
                    Breed:
                    <?php echo htmlspecialchars($row['breed']); ?>
                </p>
                <p>
                    Age:
                    <?php echo htmlspecialchars($row['age']); ?>
                </p>
                <p>
                    Gender:
                    <?php echo htmlspecialchars($row['gender']); ?>
                </p>
                <p>
                    Status:
                    <?php echo htmlspecialchars($row['status']); ?>
                </p>
                <hr>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No pets found!</p>
    <?php endif; ?>
<?php endif; ?>
<br>
<a href="available_pets.php">View Available Pets</a>
</body>
</html>