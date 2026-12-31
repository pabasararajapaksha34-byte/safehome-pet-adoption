
<?php

session_start();

// Identify account type before destroying session
$isAdmin = (($_SESSION["role"] ?? "") === "admin");

// Preserve selected language
$selectedLanguage = $_SESSION["language"] ?? "en";

// Clear all session data
$_SESSION = [];

// Delete session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Start a new session to preserve language
session_start();

$_SESSION["language"] = $selectedLanguage;

// Redirect according to account type
if ($isAdmin) {
    header("Location: admin-login.php");
} else {
    header("Location: login.php");
}

exit();

?>
