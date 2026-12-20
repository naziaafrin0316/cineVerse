
<?php

session_start();

require_once __DIR__ . "/../models/bookingModel.php";


// Check customer login.
if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../views/login.html");
    exit;
}


// Only POST requests are accepted.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: customerPayment.php");
    exit;
}


// Verify CSRF token.
$submittedToken = $_POST["csrf_token"] ?? "";
$sessionToken = $_SESSION["booking_csrf"] ?? "";

if (
    empty($submittedToken) ||
    empty($sessionToken) ||
    !hash_equals($sessionToken, $submittedToken)
) {
    $_SESSION["payment_error"] =
        "Invalid or expired request. Please try again.";

    header("Location: customerPayment.php");
    exit;
}


// Only Card payment is accepted.
$paymentMethod = $_POST["payment_method"] ?? "";

if ($paymentMethod !== "Card") {

    $_SESSION["payment_error"] =
        "Only card payment is available.";

    header("Location: customerPayment.php");
    exit;
}


// Check that the card form passed its browser-side validation.
if (($_POST["card_validation_passed"] ?? "") !== "1") {

    $_SESSION["payment_error"] =
        "Please enter valid card details before continuing.";

    header("Location: customerPayment.php");
    exit;
}


// Get booking information from the session.
$customerId = (int)$_SESSION["customer_id"];

$showId = (int)($_SESSION["selected_show_id"] ?? 0);

$seatIds = $_SESSION["selected_seat_ids"] ?? [];


// Validate booking information.
if ($showId <= 0 || !is_array($seatIds) || empty($seatIds)) {

    $_SESSION["payment_error"] =
        "Your booking information is incomplete. Please select your seats again.";

    header("Location: customerSeats.php");
    exit;
}


// Create the booking and record the simulated card payment.
$result = createCustomerBooking(
    $customerId,
    $showId,
    $seatIds,
    "Card"
);


// Handle booking failure.
if (empty($result["success"])) {

    $_SESSION["payment_error"] =
        $result["message"] ?? "Booking could not be completed.";

    header("Location: customerPayment.php");
    exit;
}


// Save the booking ID for the confirmation page.
$_SESSION["last_booking_id"] = (int)$result["booking_id"];


// Clear temporary booking information.
unset(
    $_SESSION["selected_movie_id"],
    $_SESSION["selected_show_id"],
    $_SESSION["selected_movie_name"],
    $_SESSION["selected_seat_ids"],
    $_SESSION["selected_seat_numbers"],
    $_SESSION["booking_total"],
    $_SESSION["selected_ticket_price"],
    $_SESSION["booking_csrf"],
    $_SESSION["payment_error"]
);


// Redirect to the successful booking confirmation.
header("Location: customerBookingConfirmation.php");
exit;

?>
