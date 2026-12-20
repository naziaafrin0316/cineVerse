
<?php

if (
    !isset($_SESSION["customer_id"]) ||
    !isset($showtime) ||
    !isset($seats)
) {
    header("Location: " . CINEVERSE_BASE_URL . "/views/login.html");
    exit;
}


// Initialize variables for the View.
$selectedSeatIds = isset($selectedSeatIds) && is_array($selectedSeatIds)
    ? array_map("intval", $selectedSeatIds)
    : [];

$seatError = isset($seatError) ? (string)$seatError : "";

$seats = is_array($seats) ? $seats : [];


function formatSeatShowDate(string $date): string
{
    $timestamp = strtotime($date);

    return $timestamp
        ? date("l, d F Y", $timestamp)
        : "Date unavailable";
}


function formatSeatShowTime(string $timeRange): string
{
    $parts = preg_split('/\s*-\s*/', trim($timeRange), 2);

    if (!is_array($parts) || count($parts) !== 2) {
        return $timeRange;
    }

    $start = strtotime(trim($parts[0]));
    $end = strtotime(trim($parts[1]));

    if ($start === false || $end === false) {
        return $timeRange;
    }

    return date("h:i A", $start) . " - " . date("h:i A", $end);
}


// Group seats by row.
$seatRows = [];

foreach ($seats as $seat) {

    if (preg_match('/^([A-Za-z]+)\d+$/', $seat["seat_number"], $matches)) {
        $rowName = strtoupper($matches[1]);
    } else {
        $rowName = "Other";
    }

    $seatRows[$rowName][] = $seat;
}

uksort($seatRows, "strnatcasecmp");

$ticketPrice = (float)$showtime["ticket_price"];

$selectedSeatLookup = array_fill_keys($selectedSeatIds, true);

$totalAvailable = 0;
$totalBooked = 0;

foreach ($seats as $seat) {

    if ((int)$seat["is_booked"] === 1) {
        $totalBooked++;
    } else {
        $totalAvailable++;
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Select Seats - CineVerse</title>

    <link rel="stylesheet" href="<?php echo CINEVERSE_BASE_URL; ?>/views/css/style.css">

    <style>

        .seat-page-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .seat-page-heading h1 {
            color: #e50914;
        }

        .show-details {
            max-width: 850px;
            margin: 0 auto 30px;
            padding: 22px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .show-details h2 {
            margin-top: 0;
            color: #e50914;
        }

        .show-details p {
            line-height: 1.6;
            margin: 6px 0;
        }

        .seat-selection-container {
            max-width: 850px;
            margin: 0 auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .screen {
            width: 85%;
            max-width: 550px;
            margin: 0 auto 45px;
            padding: 12px;
            text-align: center;
            color: white;
            background: #222;
            border-radius: 50% 50% 8px 8px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .seat-legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 22px;
            margin-bottom: 35px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .legend-box {
            width: 22px;
            height: 22px;
            border: 2px solid #bbb;
            border-radius: 5px;
        }

        .legend-available {
            background: #e8f5e9;
            border-color: #388e3c;
        }

        .legend-selected {
            background: #e50914;
            border-color: #e50914;
        }

        .legend-booked {
            background: #777;
            border-color: #777;
        }

        .seat-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .row-name {
            width: 25px;
            font-weight: bold;
            text-align: center;
        }

        .seat-card {
            width: 65px;
            min-height: 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 4px;
            border: 2px solid #388e3c;
            border-radius: 8px;
            cursor: pointer;
            background: #e8f5e9;
            transition: 0.2s;
        }

        .seat-card input {
            display: none;
        }

        .seat-card strong {
            font-size: 16px;
        }

        .seat-card small {
            font-size: 10px;
        }

        .seat-card.available:hover {
            background: #d4edda;
            transform: translateY(-2px);
        }

        .seat-card.selected {
            background: #e50914;
            color: white;
            border-color: #b20710;
        }

        .seat-card.booked {
            background: #777;
            color: white;
            border-color: #666;
            cursor: not-allowed;
            opacity: 0.7;
        }

        .selection-summary {
            margin-top: 35px;
            padding: 20px;
            background: #f4f4f4;
            border-radius: 8px;
            text-align: center;
        }

        .selection-summary h3 {
            color: #e50914;
        }

        .selection-summary p {
            font-size: 16px;
            margin: 9px 0;
        }

        .continue-button {
            display: block;
            width: 280px;
            max-width: 100%;
            margin: 25px auto 0;
            padding: 13px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .continue-button:hover {
            background: #b20710;
        }

        .error-message {
            max-width: 850px;
            margin: 0 auto 20px;
            padding: 12px;
            color: #b20710;
            background: #ffe5e5;
            border: 1px solid #e50914;
            border-radius: 5px;
            text-align: center;
        }

        .no-seats {
            text-align: center;
            padding: 30px;
        }

        .booking-note {
            margin-top: 20px;
            color: #666;
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 600px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .seat-selection-container {
                padding: 15px 8px;
            }

            .seat-row {
                gap: 5px;
            }

            .seat-card {
                width: 53px;
                min-height: 58px;
            }

            .screen {
                width: 95%;
            }

        }

    </style>

</head>

<body>

    <nav class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/views/customer/customer_dashboard.php">
                Dashboard
            </a>

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerNowShowing.php">
                Now Showing
            </a>

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerUpcoming.php">
                Upcoming Movies
            </a>

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerPaymentHistory.php">
                Payment History
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($_SESSION["customer_name"] ?? "Customer"); ?>

            |

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerLogout.php">
                Logout
            </a>

        </div>

    </nav>


    <main class="main-content">

        <div class="seat-page-heading">

            <h1>Select Your Seats</h1>

            <p>Choose your preferred seats for the movie.</p>

        </div>


        <section class="show-details">

            <h2>
                <?php echo htmlspecialchars($showtime["movie_name"] ?? "Movie"); ?>
            </h2>

            <p>
                <strong>Date:</strong>
                <?php echo formatSeatShowDate((string)$showtime["show_date"]); ?>
            </p>

            <p>
                <strong>Time:</strong>
                <?php echo htmlspecialchars(formatSeatShowTime((string)$showtime["show_time"])); ?>
            </p>

            <p>
                <strong>Venue:</strong>
                <?php echo htmlspecialchars($showtime["venue_name"] ?? "Venue not assigned"); ?>
            </p>

            <p>
                <strong>Hall:</strong>
                <?php echo htmlspecialchars($showtime["hall_name"]); ?>
            </p>

            <p>
                <strong>Ticket Price:</strong>
                ৳<?php echo number_format($ticketPrice, 2); ?> per seat
            </p>

        </section>


        <?php if ($seatError !== "") { ?>

            <div class="error-message">
                <?php echo htmlspecialchars($seatError); ?>
            </div>

        <?php } ?>


        <section class="seat-selection-container">

            <h2 style="text-align: center;">Available Seats</h2>

            <div class="seat-legend">

                <div class="legend-item">
                    <span class="legend-box legend-available"></span>
                    Available
                </div>

                <div class="legend-item">
                    <span class="legend-box legend-selected"></span>
                    Selected
                </div>

                <div class="legend-item">
                    <span class="legend-box legend-booked"></span>
                    Booked
                </div>

            </div>


            <div class="screen">SCREEN</div>


            <?php if (empty($seats)) { ?>

                <div class="no-seats">
                    <h3>No seats are configured for this hall.</h3>
                </div>

            <?php } else { ?>

                <form
                    method="POST"
                    action="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerSeats.php"
                    id="seat-form"
                >

                    <?php foreach ($seatRows as $rowName => $rowSeats) { ?>

                        <div class="seat-row">

                            <span class="row-name">
                                <?php echo htmlspecialchars($rowName); ?>
                            </span>


                            <?php foreach ($rowSeats as $seat) {

                                $seatId = (int)$seat["seat_id"];
                                $seatNumber = (string)$seat["seat_number"];

                                $isBooked = (int)$seat["is_booked"] === 1;

                                $isSelected = isset($selectedSeatLookup[$seatId]);

                            ?>

                                <label class="seat-card <?php
                                    echo $isBooked
                                        ? "booked"
                                        : ($isSelected ? "selected" : "available");
                                ?>">

                                    <input
                                        type="checkbox"
                                        class="seat-checkbox"
                                        name="seat_ids[]"
                                        value="<?php echo $seatId; ?>"
                                        <?php echo $isBooked ? "disabled" : ""; ?>
                                        <?php echo $isSelected && !$isBooked ? "checked" : ""; ?>
                                    >

                                    <strong>
                                        <?php echo htmlspecialchars($seatNumber); ?>
                                    </strong>

                                    <small class="seat-status">
                                        <?php echo $isBooked ? "Booked" : ($isSelected ? "Selected" : "Available"); ?>
                                    </small>

                                </label>

                            <?php } ?>

                        </div>

                    <?php } ?>


                    <div class="selection-summary">

                        <h3>Booking Summary</h3>

                        <p>
                            Selected Seats:
                            <strong id="selected-count">0</strong>
                        </p>

                        <p>
                            Price Per Seat:
                            <strong>৳<?php echo number_format($ticketPrice, 2); ?></strong>
                        </p>

                        <p>
                            Total Amount:
                            <strong id="total-price">৳0.00</strong>
                        </p>

                    </div>


                    <button type="submit" class="continue-button">
                        Continue to Payment
                    </button>


                    <p class="booking-note">
                        Your seat selection is checked again before booking.
                        Seats are not reserved until the booking is completed.
                    </p>

                </form>

            <?php } ?>

        </section>

    </main>


    <script>

        const seatCards = document.querySelectorAll(".seat-card");

        const seatCheckboxes = document.querySelectorAll(".seat-checkbox");

        const selectedCount = document.getElementById("selected-count");

        const totalPrice = document.getElementById("total-price");

        const ticketPrice = <?php echo json_encode($ticketPrice); ?>;


        function updateBookingTotal() {

            let count = 0;

            seatCheckboxes.forEach(function(checkbox) {

                const card = checkbox.closest(".seat-card");
                const status = card.querySelector(".seat-status");

                if (checkbox.checked && !checkbox.disabled) {

                    count++;

                    card.classList.add("selected");
                    card.classList.remove("available");

                    status.textContent = "Selected";

                } else if (!checkbox.disabled) {

                    card.classList.remove("selected");
                    card.classList.add("available");

                    status.textContent = "Available";

                }

            });

            selectedCount.textContent = count;

            totalPrice.textContent =
                "৳" + (count * ticketPrice).toFixed(2);

        }


        seatCheckboxes.forEach(function(checkbox) {

            checkbox.addEventListener("change", updateBookingTotal);

        });


        document.getElementById("seat-form")?.addEventListener(
            "submit",
            function(event) {

                const hasSelectedSeat = Array.from(seatCheckboxes).some(
                    checkbox => checkbox.checked && !checkbox.disabled
                );

                if (!hasSelectedSeat) {

                    event.preventDefault();

                    alert("Please select at least one available seat.");

                }

            }
        );


        updateBookingTotal();

    </script>

</body>

</html>
