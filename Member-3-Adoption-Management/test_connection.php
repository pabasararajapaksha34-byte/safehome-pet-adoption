<?php

session_start();

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    http_response_code(403);
    exit("Access denied.");
}

require_once __DIR__ . "/config/database.php";

echo "Database Connected Successfully!";

?>