<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeHome - Pet Management</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f7f5;
        margin: 0;
        text-align: center;
    }

    header {
        background: #286b52;
        color: white;
        padding: 30px;
    }

    .container {
        width: 95%;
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
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        min-height: 220px;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .card h3 {
        margin-bottom: 10px;
    }

    .card p {
        min-height: 40px;
    }

    .btn {
        display: inline-block;
        background: #286b52;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 6px;
    }

    .btn:hover {
        background: #194c39;
    }

    .back-btn {
        display: inline-block;
        background: #245c3a;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 7px;
        margin: 15px;
    }

    footer {
        margin-top: 40px;
        padding: 20px;
    }

    @media (max-width: 900px) {
        .dashboard {
            grid-template-columns: repeat(2, 1fr);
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
    <h1>SafeHome</h1>
    <h2>Pet Management Dashboard</h2>
    <p>Manage Pets Easily</p>
</header>

<div class="container">

    <div class="dashboard">

        <div class="card">
            <h3>Add New Pet</h3>
            <p>Add a new pet to the system.</p>
            <a class="btn" href="add_pet.php">Add Pet</a>
        </div>

        <div class="card">
            <h3>View Pets</h3>
            <p>View all pets in the system.</p>
            <a class="btn" href="available_pets.php">View Pets</a>
        </div>

        <div class="card">
            <h3>Update Pet</h3>
            <p>Update existing pet details.</p>
            <a class="btn" href="available_pets.php">Update Pet</a>
        </div>

        <div class="card">
            <h3>Delete Pet</h3>
            <p>Remove a pet from the system.</p>
            <a class="btn" href="delete_pet.php">Delete Pet</a>
        </div>

        <div class="card">
            <h3>Search Pet</h3>
            <p>Find pets by name or species.</p>
            <a class="btn" href="search_pet.php">Search Pet</a>
        </div>

    </div>

    <br>

    <a href="index.php" class="back-btn">← Back to Home</a>

</div>

<footer>
    <p>SafeHome Pet Adoption System</p>
</footer>

</body>
</html>