<?php

session_start();

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../views/customer/customer_login.php");
    exit;
}

require_once __DIR__ . "/../models/customerModel.php";

$movies = getCustomerMoviesByStatus("Upcoming");

$pageTitle = "Upcoming Movies";
$pageDescription = "Discover movies coming soon to CineVerse.";

require_once __DIR__ . "/../views/customer/upcoming.php";

?>