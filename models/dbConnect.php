
<?php

// Detect the current CineVerse project folder automatically.
$projectRoot = realpath(__DIR__ . "/..");

$documentRoot = isset($_SERVER["DOCUMENT_ROOT"])
    ? realpath($_SERVER["DOCUMENT_ROOT"])
    : false;

$baseUrl = "";

if ($projectRoot !== false && $documentRoot !== false) {

    $projectPath = rtrim(
        str_replace("\\", "/", $projectRoot),
        "/"
    );

    $documentPath = rtrim(
        str_replace("\\", "/", $documentRoot),
        "/"
    );

    if (
        strncasecmp(
            $projectPath,
            $documentPath,
            strlen($documentPath)
        ) === 0
    ) {

        $relativePath = substr(
            $projectPath,
            strlen($documentPath)
        );

        $baseUrl = rtrim($relativePath, "/");

    }
}

if (!defined("CINEVERSE_BASE_URL")) {
    define("CINEVERSE_BASE_URL", $baseUrl);
}


// Database Connection
$host = "localhost";
$username = "root";
$password = "";
$database = "cineverse";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

?>
