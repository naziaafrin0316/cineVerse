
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

if ($movieId <= 0 || $showId <= 0) {
    header("Location: customerNowShowing.php");
    exit;
}

// Verify that the selected showtime is still available.
$showtime = getCustomerShowtimeById($showId, $movieId);

if (!$showtime) {

    unset(
        $_SESSION["selected_movie_id"],
        $_SESSION["selected_show_id"],
        $_SESSION["selected_movie_name"],
        $_SESSION["selected_seat_ids"],
        $_SESSION["selected_seat_numbers"],
        $_SESSION["booking_total"],
        $_SESSION["selected_ticket_price"]
    );

    $_SESSION["customer_booking_error"] =
        "This showtime is no longer available.";

    header("Location: customerNowShowing.php");
    exit;
}

// Get current seat availability.
$seats = getSeatsForShowtime(
    $showId,
    (int)$showtime["hall_id"]
);

$seatError = "";

$selectedSeatIds = array_map(
    "intval",
    $_SESSION["selected_seat_ids"] ?? []
);

$selectedSeatNumbers = [];

// Process selected seats.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $requestedSeats = $_POST["seat_ids"] ?? [];

    if (!is_array($requestedSeats) || empty($requestedSeats)) {

        $seatError = "Please select at least one seat.";
        $requestedSeats = [];
    }

    $selectedIds = [];

    if ($seatError === "") {

        foreach ($requestedSeats as $seatId) {

            $validatedId = filter_var(
                $seatId,
                FILTER_VALIDATE_INT
            );

            if ($validatedId === false || $validatedId <= 0) {
                $seatError = "Invalid seat selection.";
                break;
            }

            $selectedIds[] = (int)$validatedId;
        }
    }

    $selectedIds = array_values(array_unique($selectedIds));

    $selectedSeatIds = $selectedIds;

    if ($seatError === "") {

        // Create a list of currently available seats.
        $availableSeats = [];

        foreach ($seats as $seat) {

            if ((int)$seat["is_booked"] === 0) {
                $availableSeats[(int)$seat["seat_id"]] = $seat;
            }
        }

        // Validate every selected seat.
        foreach ($selectedIds as $seatId) {

            if (!isset($availableSeats[$seatId])) {

                $seatError =
                    "One or more selected seats are no longer available.";

                break;
            }

            $selectedSeatNumbers[] =
                $availableSeats[$seatId]["seat_number"];
        }

        if ($seatError === "" && empty($selectedIds)) {
            $seatError = "Please select at least one seat.";
        }

        // Save selection in the session.
        if ($seatError === "") {

            $ticketPrice = (float)$showtime["ticket_price"];

            $totalAmount = $ticketPrice * count($selectedIds);

            $_SESSION["selected_seat_ids"] = $selectedIds;

            $_SESSION["selected_seat_numbers"] = $selectedSeatNumbers;

            $_SESSION["booking_total"] = $totalAmount;

            $_SESSION["selected_ticket_price"] = $ticketPrice;

            // Open the payment controller, not the View directly.
            header("Location: customerPayment.php");
            exit;
        }
    }
}

// Load the seat-selection page.
require_once __DIR__ . "/../views/customer/seats.php";

?>
