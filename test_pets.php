<?php

include 'db.php';

$sql = "SELECT * FROM Pets";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        echo "Pet Name: " . $row["name"] . "<br>";
        echo "Species: " . $row["species"] . "<br>";
        echo "Breed: " . $row["breed"] . "<br>";
        echo "Age: " . $row["age"] . "<br>";
        echo "<hr>";
    }

} else {
    echo "No Pets Available";
}

?>