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

$movies = getCustomerMoviesByStatus("Now Showing");

$pageTitle = "Now Showing Movies";
$pageDescription = "Explore movies currently available at CineVerse.";

require_once __DIR__ . "/../views/customer/new_movies.php";

?>