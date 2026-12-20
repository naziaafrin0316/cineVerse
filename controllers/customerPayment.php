<?php

session_start();

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../views/login.html");
    exit;
}

require_once __DIR__ . "/../models/customerModel.php";
require_once __DIR__ . "/../models/bookingModel.php";


$movieId = (int)($_SESSION["selected_movie_id"] ?? 0);
$showId = (int)($_SESSION["selected_show_id"] ?? 0);

$selectedSeatIds = $_SESSION["selected_seat_ids"] ?? [];


if (
    $movieId <= 0 ||
    $showId <= 0 ||
    !is_array($selectedSeatIds) ||
    empty($selectedSeatIds)
) {
    header("Location: customerNowShowing.php");
    exit;
}


// Verify selected showtime.
$showtime = getCustomerShowtimeById($showId, $movieId);

if (!$showtime) {

    $_SESSION["customer_booking_error"] =
        "This showtime is no longer available.";

    header("Location: customerNowShowing.php");
    exit;
}


// Check seat availability again.
$seats = getSeatsForShowtime(
    $showId,
    (int)$showtime["hall_id"]
);

$availableSeats = [];

foreach ($seats as $seat) {

    if ((int)$seat["is_booked"] === 0) {
        $availableSeats[(int)$seat["seat_id"]] = $seat;
    }

}


$selectedSeatNumbers = [];

foreach ($selectedSeatIds as $seatId) {

    $seatId = (int)$seatId;

    if (!isset($availableSeats[$seatId])) {

        unset(
            $_SESSION["selected_seat_ids"],
            $_SESSION["selected_seat_numbers"],
            $_SESSION["booking_total"],
            $_SESSION["selected_ticket_price"]
        );

        $_SESSION["customer_seat_error"] =
            "A selected seat is no longer available. Please select your seats again.";

        header("Location: customerSeats.php");
        exit;
    }

    $selectedSeatNumbers[] =
        $availableSeats[$seatId]["seat_number"];

}


// Calculate price using the database ticket price.
$ticketPrice = (float)$showtime["ticket_price"];

$bookingTotal = $ticketPrice * count($selectedSeatIds);


// Save verified values.
$_SESSION["selected_seat_numbers"] = $selectedSeatNumbers;
$_SESSION["booking_total"] = $bookingTotal;
$_SESSION["selected_ticket_price"] = $ticketPrice;


// Customer information.
$customerName = $_SESSION["customer_name"] ?? "Customer";
$customerEmail = $_SESSION["customer_email"] ?? "";


// Generate security token.
if (empty($_SESSION["booking_csrf"])) {
    $_SESSION["booking_csrf"] = bin2hex(random_bytes(32));
}


// Payment error message.
$paymentError = $_SESSION["payment_error"] ?? "";

unset($_SESSION["payment_error"]);


// Load payment page.
require_once __DIR__ . "/../views/customer/payment.php";

?>