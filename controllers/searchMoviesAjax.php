
<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

if (
    !isset($_SESSION["staff_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "staff"
) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access."
    ]);

    exit;
}

require_once __DIR__ . "/../models/movieModel.php";

$searchTerm = trim($_GET["search"] ?? "");

$movieList = getMovieList($searchTerm);

echo json_encode([
    "success" => true,
    "movies" => $movieList
], JSON_UNESCAPED_UNICODE);

exit;

?>
