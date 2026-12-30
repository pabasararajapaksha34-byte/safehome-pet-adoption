
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supportedLanguages = ["en", "si", "ta"];

if (isset($_GET["lang"])) {
    $selectedLanguage = $_GET["lang"];

    if (in_array($selectedLanguage, $supportedLanguages, true)) {
        $_SESSION["language"] = $selectedLanguage;
    }
}

$lang = $_SESSION["language"] ?? "en";

$languageFile = __DIR__ . "/languages/" . $lang . ".php";

if (!file_exists($languageFile)) {
    $lang = "en";
    $_SESSION["language"] = "en";
    $languageFile = __DIR__ . "/languages/en.php";
}

$translations = require $languageFile;

function t($key)
{
    global $translations;
    return $translations[$key] ?? $key;
}
