
<?php

if (
    !isset($showtime) ||
    !isset($selectedSeatNumbers) ||
    !isset($bookingTotal) ||
    !isset($_SESSION["customer_id"])
) {
    header("Location: " . CINEVERSE_BASE_URL . "/controllers/customerNowShowing.php");
    exit;
}

$ticketPrice = (float)($ticketPrice ?? $showtime["ticket_price"] ?? 0);
$paymentError = (string)($paymentError ?? "");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Card Payment - CineVerse</title>

    <link rel="stylesheet" href="<?php echo CINEVERSE_BASE_URL; ?>/views/css/style.css">

    <style>

        .payment-container {
            max-width: 750px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .payment-container h1,
        .payment-container h2 {
            color: #e50914;
            text-align: center;
        }

        .booking-summary {
            padding: 20px;
            margin-bottom: 25px;
            background: #f4f4f4;
            border-radius: 8px;
        }

        .booking-summary p {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            line-height: 1.5;
        }

        .booking-summary .total {
            border-top: 1px solid #ccc;
            padding-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #e50914;
        }

        .card-details {
            margin-top: 25px;
            padding: 22px;
            border: 2px solid #ddd;
            border-radius: 8px;
        }

        .card-details h2 {
            margin-top: 0;
        }

        .card-icons {
            text-align: center;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: bold;
            color: #555;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #e50914;
        }

        .card-row {
            display: flex;
            gap: 15px;
        }

        .card-row .form-group {
            flex: 1;
            min-width: 0;
        }

        .payment-error,
        .card-validation-error {
            padding: 12px;
            margin-bottom: 20px;
            background: #ffe5e5;
            color: #b20710;
            border-radius: 5px;
            text-align: center;
        }

        .card-validation-error {
            display: none;
            margin-top: 15px;
            margin-bottom: 0;
        }

        .pay-button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        .pay-button:hover {
            background: #b20710;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        @media (max-width: 600px) {

            .payment-container {
                padding: 18px;
            }

            .card-row {
                flex-direction: column;
                gap: 0;
            }

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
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
            <?php echo htmlspecialchars($customerName ?? ($_SESSION["customer_name"] ?? "Customer")); ?>

            |

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerLogout.php">
                Logout
            </a>

        </div>

    </nav>


    <main class="main-content">

        <section class="payment-container">

            <h1>Card Payment</h1>

            <p style="text-align: center;">
                Review your booking and enter your card details.
            </p>


            <?php if ($paymentError !== "") { ?>

                <div class="payment-error">
                    <?php echo htmlspecialchars($paymentError); ?>
                </div>

            <?php } ?>


            <div class="booking-summary">

                <h2>Booking Summary</h2>

                <p>
                    <strong>Movie</strong>
                    <span>
                        <?php echo htmlspecialchars($showtime["movie_name"]); ?>
                    </span>
                </p>

                <p>
                    <strong>Date</strong>
                    <span>
                        <?php echo htmlspecialchars(date("d F Y", strtotime($showtime["show_date"]))); ?>
                    </span>
                </p>

                <p>
                    <strong>Time</strong>
                    <span>
                        <?php echo htmlspecialchars($showtime["show_time"]); ?>
                    </span>
                </p>

                <p>
                    <strong>Hall</strong>
                    <span>
                        <?php echo htmlspecialchars($showtime["hall_name"]); ?>
                    </span>
                </p>

                <p>
                    <strong>Venue</strong>
                    <span>
                        <?php echo htmlspecialchars($showtime["venue_name"] ?? "Venue not assigned"); ?>
                    </span>
                </p>

                <p>
                    <strong>Seats</strong>
                    <span>
                        <?php echo htmlspecialchars(implode(", ", $selectedSeatNumbers)); ?>
                    </span>
                </p>

                <p>
                    <strong>Number of Tickets</strong>
                    <span>
                        <?php echo count($selectedSeatNumbers); ?>
                    </span>
                </p>

                <p>
                    <strong>Price Per Seat</strong>
                    <span>
                        ৳<?php echo number_format($ticketPrice, 2); ?>
                    </span>
                </p>

                <p class="total">
                    <strong>Total Amount</strong>
                    <span>
                        ৳<?php echo number_format($bookingTotal, 2); ?>
                    </span>
                </p>

            </div>


            <form
                method="POST"
                action="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerCompleteBooking.php"
                id="payment-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION["booking_csrf"] ?? ""); ?>"
                >

                <input
                    type="hidden"
                    name="payment_method"
                    value="Card"
                >

                <input
                    type="hidden"
                    name="card_validation_passed"
                    id="card-validation-passed"
                    value=""
                >


                <div class="card-details">

                    <h2>Enter Card Details</h2>

                    <div class="card-icons">
                        Credit Card / Debit Card
                    </div>


                    <div class="form-group">

                        <label for="cardholder-name">
                            Cardholder Name
                        </label>

                        <input
                            type="text"
                            id="cardholder-name"
                            placeholder="Name on card"
                            maxlength="80"
                            autocomplete="off"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="card-number">
                            Card Number
                        </label>

                        <input
                            type="text"
                            id="card-number"
                            placeholder="1234 5678 9012 3456"
                            inputmode="numeric"
                            maxlength="19"
                            autocomplete="off"
                            required
                        >

                    </div>


                    <div class="card-row">

                        <div class="form-group">

                            <label for="card-expiry">
                                Expiry Date
                            </label>

                            <input
                                type="text"
                                id="card-expiry"
                                placeholder="MM/YY"
                                inputmode="numeric"
                                maxlength="5"
                                autocomplete="off"
                                required
                            >

                        </div>


                        <div class="form-group">

                            <label for="card-cvv">
                                CVV
                            </label>

                            <input
                                type="password"
                                id="card-cvv"
                                placeholder="123"
                                inputmode="numeric"
                                maxlength="3"
                                autocomplete="off"
                                required
                            >

                        </div>

                    </div>


                    <div
                        class="card-validation-error"
                        id="card-validation-error"
                    ></div>

                </div>


                <button type="submit" class="pay-button">

                    Pay ৳<?php echo number_format($bookingTotal, 2); ?>

                </button>

            </form>


            <a
                class="back-link"
                href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerSeats.php"
            >
                Back to Seat Selection
            </a>

        </section>

    </main>


    <script>

        const paymentForm = document.getElementById("payment-form");

        const cardInput = document.getElementById("card-number");

        const expiryInput = document.getElementById("card-expiry");


        // Add a space after every four card digits.
        cardInput.addEventListener("input", function() {

            let digits = this.value.replace(/\D/g, "").slice(0, 16);

            this.value = digits.match(/.{1,4}/g)?.join(" ") || "";

        });


        // Automatically format expiry date as MM/YY.
        expiryInput.addEventListener("input", function() {

            let digits = this.value.replace(/\D/g, "").slice(0, 4);

            if (digits.length > 2) {

                this.value =
                    digits.substring(0, 2) + "/" + digits.substring(2);

            } else {

                this.value = digits;

            }

        });


        // Validate card details.
        paymentForm.addEventListener("submit", function(event) {

            event.preventDefault();

            const name =
                document.getElementById("cardholder-name").value.trim();

            const card =
                cardInput.value.replace(/\s/g, "");

            const expiry =
                expiryInput.value.trim();

            const cvv =
                document.getElementById("card-cvv").value.trim();

            const error =
                document.getElementById("card-validation-error");


            error.style.display = "none";
            error.textContent = "";


            if (name === "") {

                showError("Please enter the cardholder name.");
                return;

            }


            if (!/^\d{16}$/.test(card)) {

                showError("Card number must contain exactly 16 digits.");
                return;

            }


            if (!/^(0[1-9]|1[0-2])\/\d{2}$/.test(expiry)) {

                showError("Please enter expiry date in MM/YY format.");
                return;

            }


            const parts = expiry.split("/");

            const month = parseInt(parts[0], 10);

            const year = 2000 + parseInt(parts[1], 10);

            const today = new Date();


            if (
                year < today.getFullYear() ||
                (year === today.getFullYear() &&
                month < today.getMonth() + 1)
            ) {

                showError("Your card has expired.");
                return;

            }


            if (!/^\d{3}$/.test(cvv)) {

                showError("CVV must contain exactly 3 digits.");
                return;

            }


            document.getElementById("card-validation-passed").value = "1";

            paymentForm.submit();

        });


        function showError(message) {

            const error =
                document.getElementById("card-validation-error");

            error.textContent = message;

            error.style.display = "block";

        }

    </script>

</body>

</html>
