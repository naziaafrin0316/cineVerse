<?php

session_start();

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../views/login.html");
    exit;
}

require_once __DIR__ . "/../models/bookingModel.php";
require_once __DIR__ . "/../models/customerCancellationModel.php";

$customerId = (int) $_SESSION["customer_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $bookingId = filter_var(
        $_POST["booking_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($bookingId === false || $bookingId === null || $bookingId <= 0) {

        $_SESSION["customer_error"] = "Invalid booking selection.";

    } else {

        $cancelled = cancelCustomerBooking(
            $bookingId,
            $customerId
        );

        if ($cancelled) {
            $_SESSION["customer_success"] =
                "Booking cancelled successfully. No refund has been processed.";
        } else {
            $_SESSION["customer_error"] =
                "Unable to cancel this booking. It may already be cancelled or the show may have started.";
        }
    }

    header("Location: customerPaymentHistory.php");
    exit;
}

$paymentHistory = getCustomerPaymentHistory($customerId);

$cancellableBookingIds = getCancellableCustomerBookingIds($customerId);

$error = $_SESSION["customer_error"] ?? "";
$success = $_SESSION["customer_success"] ?? "";

unset($_SESSION["customer_error"]);
unset($_SESSION["customer_success"]);

require_once __DIR__ . "/../views/customer/payment_history.php";

?>