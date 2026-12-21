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
<style>
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; background: #f4f7f5; margin: 0; color: #263b32; }
header { background: #286b52; color: white; text-align: center; padding: 25px 15px; }
.container { width: 92%; max-width: 850px; margin: 35px auto; }
.panel, .pet-result { background: white; padding: 25px; border-radius: 13px; box-shadow: 0 3px 12px rgba(0,0,0,.08); margin-bottom: 20px; }
form { display: flex; gap: 10px; flex-wrap: wrap; }
input[type="text"] { flex: 1; min-width: 200px; padding: 12px; border: 1px solid #cbd5ce; border-radius: 7px; font-size: 15px; }
button, .btn { background: #286b52; color: white; border: 0; border-radius: 7px; padding: 12px 20px; cursor: pointer; text-decoration: none; display: inline-block; }
button:hover, .btn:hover { background: #194c39; }
.pet-result h3 { color: #245c3a; margin-top: 0; }
.actions { text-align: center; margin: 25px 0; }
.actions a { margin: 5px; }
.back { background: #64786d; }
</style>
</head>
<body>
<header><h1>🐾 SafeHome</h1><h2>Search Pets</h2><p>Find your new companion</p></header>
<div class="container">
 <div class="panel">
 <form method="GET">
 <input type="text" name="search" placeholder="Enter pet name, species or breed" value="<?php echo htmlspecialchars($search); ?>" required>
 <button type="submit">■ Search</button>
 </form>
 </div>
 <?php if ($result !== null): ?>
 <?php if ($result->num_rows > 0): ?>
 <?php while ($row = $result->fetch_assoc()): ?>
 <div class="pet-result">
 <h3> <?php echo htmlspecialchars($row['name']); ?></h3>
 <p><strong>Species:</strong> <?php echo htmlspecialchars($row['species']); ?></p>
 <p><strong>Breed:</strong> <?php echo htmlspecialchars($row['breed']); ?></p>
 <p><strong>Age:</strong> <?php echo htmlspecialchars($row['age']); ?></p>
 <p><strong>Gender:</strong> <?php echo htmlspecialchars($row['gender']); ?></p>
 <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>
 </div>
 <?php endwhile; ?>
 <?php else: ?>
 <div class="panel"><p>■ No pets found!</p></div>
 <?php endif; ?>
 <?php endif; ?>

    <br><br><br>
        <div class="footer-buttons">
        <a class="btn" href="available_pets.php">⬅ View Available Pets</a>
        <a class="btn back" href="pet_dashboard.php">⬅ Back to Dashboard</a>
        <a class="btn back" href="index.php">⬅ Back to Home</a>
    </div>

</div>
</body>
</html>