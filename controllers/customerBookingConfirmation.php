
<?php

session_start();

require_once __DIR__ . "/../models/bookingModel.php";

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../views/login.html");
    exit();
}

$bookingId = (int) ($_SESSION["last_booking_id"] ?? 0);

if ($bookingId <= 0) {
    header("Location: customerNowShowing.php");
    exit();
}

$confirmation = getCustomerBookingConfirmation(
    $bookingId,
    (int) $_SESSION["customer_id"]
);

if (!$confirmation) {
    header("Location: customerNowShowing.php");
    exit();
}

require_once __DIR__ . "/../views/customer/payment_success.php";

?>
