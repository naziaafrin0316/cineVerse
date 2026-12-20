
<?php

session_start();

if (
    !isset($_SESSION["staff_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "staff"
) {
    header("Location: ../views/staff/staff_login.php");
    exit;
}

require_once __DIR__ . "/../models/bookingModel.php";


// Search Booking History
$searchTerm = trim($_GET["search"] ?? "");

$bookingList = getBookingHistory($searchTerm);


// Load View
require_once __DIR__ . "/../views/staff/booking_history.php";

?>
