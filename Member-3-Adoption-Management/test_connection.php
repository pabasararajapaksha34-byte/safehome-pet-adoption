
<?php

// Include database connection
require_once __DIR__ . "/config/database.php";

// Check database connection
if ($conn->connect_error) {

    die("Database Connection Failed: " . $conn->connect_error);

} else {

    echo "Database Connected Successfully!";

}

?>
