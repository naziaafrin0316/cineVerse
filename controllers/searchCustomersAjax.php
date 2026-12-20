<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

if (
    !isset($_SESSION["admin_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "admin"
) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access."
    ]);

    exit;
}

require_once __DIR__ . "/../models/adminCustomerModel.php";

$searchInput = $_GET["search"] ?? "";
$searchTerm = is_string($searchInput) ? trim($searchInput) : "";

$customerList = getAdminCustomerList($searchTerm);

echo json_encode([
    "success" => true,
    "customers" => $customerList
], JSON_UNESCAPED_UNICODE);

exit;

?>