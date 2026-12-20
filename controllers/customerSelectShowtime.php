<?php

session_start();

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../views/login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: customerNowShowing.php");
    exit;
}

require_once __DIR__ . "/../models/customerModel.php";

$movieId = filter_input(INPUT_POST, "movie_id", FILTER_VALIDATE_INT);
$showId = filter_input(INPUT_POST, "show_id", FILTER_VALIDATE_INT);


// Validate submitted IDs.
if (!$movieId || !$showId || $movieId < 1 || $showId < 1) {

    $_SESSION["customer_showtime_error"] =
        "Please select a valid showtime.";

    header("Location: customerNowShowing.php");
    exit;
}


// Verify movie and showtime.
$movie = getCustomerMovieForBooking($movieId);

$showtime = getCustomerShowtimeById($showId, $movieId);


if (!$movie || !$showtime) {

    $_SESSION["customer_showtime_error"] =
        "The selected showtime is no longer available.";

    header("Location: customerShowtimes.php?movie_id=" . $movieId);
    exit;
}


// Save selected movie and showtime.
$_SESSION["selected_movie_id"] = (int)$movieId;

$_SESSION["selected_show_id"] = (int)$showId;

$_SESSION["selected_movie_name"] = $movie["movie_name"];


// Clear any previous seat selection.
unset(
    $_SESSION["selected_seat_ids"],
    $_SESSION["selected_seat_numbers"],
    $_SESSION["booking_total"],
    $_SESSION["selected_ticket_price"]
);


// IMPORTANT: Open the controller, NOT the View.
header("Location: customerSeats.php");
exit;

?>