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

$movieId = filter_input(INPUT_GET, "movie_id", FILTER_VALIDATE_INT);

if (!$movieId || $movieId < 1) {
    header("Location: customerNowShowing.php");
    exit;
}

$movie = getCustomerMovieForBooking($movieId);

if (!$movie) {
    $_SESSION["customer_booking_error"] =
        "This movie is not currently available for booking.";

    header("Location: customerNowShowing.php");
    exit;
}

$showtimes = getCustomerShowtimesByMovieId($movieId);

require_once __DIR__ . "/../views/customer/showtimes.php";

?>