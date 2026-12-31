
<?php
session_start();

// Only logged-in administrators can access this dashboard.
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../Member-1-User-Management/admin-login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SafeHome - Pet Management</title>
<style>
* {
    box-sizing: border-box;
}
body {
    font-family: Arial, sans-serif;
    background: #f4f7f5;
    margin: 0;
    text-align: center;
    color: #263b32;
}
header {
    background: #286b52;
    color: white;
    padding: 20px 5%;
}
.header-top {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 45px;
}

header h1 {
    margin: 0;
    font-size: 30px;
}

.nav-buttons {
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
}
.nav-buttons a {
    background: white;
    color: #245c3a;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
}
.nav-buttons a:hover {
    background: #e1f0e3;
}
.header-title {
    margin-top: 25px;
}
.header-title h2 {
    margin-bottom: 8px;
}
.container {
    width: 95%;
    max-width: 1200px;
    margin: 40px auto;
}
.dashboard {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 20px;
    align-items: stretch;
}
.card {
    background: white;
    padding: 25px 18px;
    border-radius: 14px;
    box-shadow: 0 3px 12px rgba(0,0,0,.09);
    min-height: 240px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.card p {
    min-height: 45px;
    line-height: 1.5;
}

.btn {
    display: block;
    width: 150px;
    text-align: center;
    margin-top: auto;
    background: #286b52;
    color: white;
    padding: 12px 10px;
    text-decoration: none;
    border-radius: 7px;
    font-size: 15px;
    font-weight: bold;
}

.btn:hover {
    background: #194c39;
}
.btn, .back-btn {
    display: inline-block;
    background: #286b52;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 7px;
    transition: background .2s;
}
.btn:hover, .back-btn:hover {
    background: #194c39;
}
.back-section {
    margin-top: 35px;
}
.back-btn {
    display: inline-block;
    background: #1f634a;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 7px;
    margin: 15px;
}

.back-btn:hover {
    background: #194c39;
}
footer {
    margin-top: 40px;
    padding: 20px;
    color: #64786d;
}
@media (max-width: 1050px) {
    .dashboard {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 700px) {
    .dashboard {
        grid-template-columns: repeat(2, 1fr);
    }
    .header-top {
        flex-direction: column;
    }
}
@media (max-width: 500px) {
    .dashboard {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>
<header>
<div class="header-top">
    <h1>🐾 SafeHome</h1>
</div>
<div class="header-title">
    <h2>Pet Management Dashboard</h2>
    <p>Manage Pets Easily</p>
</div>
</header>
<div class="container">
<div class="dashboard">
    <div class="card">
        <div class="emoji">🐾</div>
        <h3>Add New Pet</h3>
        <p>Add a new pet to the system.</p>
        <a class="btn" href="add_pet.php"> Add Pet</a>
    </div>
    <div class="card">
        <div class="emoji">🐶</div>
        <h3>View Pets</h3>
        <p>View all pets in the system.</p>
        <a class="btn" href="available_pets.php"> View Pets</a>
    </div>
    <div class="card">
        <div class="emoji">✏️</div>
        <h3>Update Pet</h3>
        <p>Update existing pet details.</p>
        <a class="btn" href="available_pets.php"> Update Pet</a>
    </div>
    <div class="card">
        <div class="emoji">🗑️</div>
        <h3>Delete Pet</h3>
        <p>Remove a pet from the system.</p>
        <a class="btn" href="available_pets.php"> Delete Pet</a>
    </div>
    <div class="card">
        <div class="emoji">🔍</div>
        <h3>Search Pet</h3>
        <p>Find pets by name or species.</p>
        <a class="btn" href="search_pet.php">🔍 Search Pet</a>
    </div>
</div>
<div class="back-section">
    <a href="../index.php" class="back-btn">⬅ Back to Home</a>
</div>
</div>
<footer>
    <p>🐾 SafeHome Pet Adoption System</p>
    <p>©️ 2026 All Rights Reserved.</p>
</footer>
</body>
</html>