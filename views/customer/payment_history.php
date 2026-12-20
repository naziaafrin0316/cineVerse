
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: " . CINEVERSE_BASE_URL . "/views/login.html");
    exit;
}

$paymentHistory = $GLOBALS["paymentHistory"] ?? [];
$cancellableBookingIds = $GLOBALS["cancellableBookingIds"] ?? [];

$error = $GLOBALS["error"] ?? "";
$success = $GLOBALS["success"] ?? "";

if (!is_array($paymentHistory)) {
    $paymentHistory = [];
}

if (!is_array($cancellableBookingIds)) {
    $cancellableBookingIds = [];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment History - CineVerse</title>

    <link rel="stylesheet" href="<?php echo CINEVERSE_BASE_URL; ?>/views/css/style.css">

    <style>

        .history-container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .history-container h1 {
            color: #e50914;
            text-align: center;
            margin-bottom: 10px;
        }

        .history-description {
            text-align: center;
            margin-bottom: 30px;
            color: #666;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        .history-table th,
        .history-table td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .history-table th {
            background: #e50914;
            color: white;
        }

        .history-table tr:nth-child(even) {
            background: #f8f8f8;
        }

        .status-paid {
            color: #198754;
            font-weight: bold;
        }

        .status-confirmed {
            color: #198754;
            font-weight: bold;
        }

        .status-cancelled {
            color: #e50914;
            font-weight: bold;
        }

        .cancel-button {
            background: #e50914;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .cancel-button:hover {
            background: #b20710;
        }

        .success-message {
            color: #198754;
            background: #e8f5e9;
            padding: 12px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .error-message {
            color: #e50914;
            background: #ffe8e8;
            padding: 12px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .notice {
            margin-top: 15px;
            color: #777;
            font-size: 13px;
            text-align: center;
        }

        .empty-message {
            padding: 30px;
            text-align: center;
            background: #f5f5f5;
            border-radius: 6px;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            padding: 11px 22px;
            background: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-button:hover {
            background: #b20710;
        }

        .history-footer {
            text-align: center;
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

        <section class="history-container">

            <h1>My Payment History</h1>

            <p class="history-description">
                View your previous bookings and payment details.
            </p>


            <?php if ($error !== "") { ?>

                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php } ?>


            <?php if ($success !== "") { ?>

                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>

            <?php } ?>


            <?php if (empty($paymentHistory)) { ?>

                <div class="empty-message">

                    <h3>No Payment History Found</h3>

                    <p>
                        Your completed bookings and payments will appear here.
                    </p>

                </div>

            <?php } else { ?>

                <div class="table-container">

                    <table class="history-table">

                        <thead>

                            <tr>
                                <th>Payment Date</th>
                                <th>Booking ID</th>
                                <th>Movie</th>
                                <th>Show Date</th>
                                <th>Show Time</th>
                                <th>Hall</th>
                                <th>Seats</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Payment Status</th>
                                <th>Booking Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($paymentHistory as $payment) { ?>

                                <tr>

                                    <td>
                                        <?php
                                        echo !empty($payment["payment_date"])
                                            ? htmlspecialchars(date("d M Y", strtotime($payment["payment_date"])))
                                            : "N/A";
                                        ?>
                                    </td>

                                    <td>
                                        #<?php echo (int) $payment["booking_id"]; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["movie_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(date("d M Y", strtotime($payment["show_date"]))); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["show_time"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["hall_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["seat_numbers"] ?? "N/A"); ?>
                                    </td>

                                    <td>
                                        ৳<?php echo number_format((float) $payment["amount"], 2); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["payment_method"]); ?>
                                    </td>

                                    <td class="status-paid">
                                        <?php echo htmlspecialchars(ucfirst($payment["payment_status"])); ?>
                                    </td>

                                    <td class="<?php
                                        echo strtolower($payment["booking_status"]) === "cancelled"
                                            ? "status-cancelled"
                                            : "status-confirmed";
                                    ?>">
                                        <?php echo htmlspecialchars(ucfirst($payment["booking_status"])); ?>
                                    </td>

                                    <td>

                                        <?php if (
                                            in_array(
                                                (int) $payment["booking_id"],
                                                $cancellableBookingIds,
                                                true
                                            )
                                        ) { ?>

                                            <form
                                                method="POST"
                                                action="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerPaymentHistory.php"
                                                onsubmit="return confirm('Are you sure you want to cancel this booking? No refund will be processed.');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="booking_id"
                                                    value="<?php echo (int) $payment["booking_id"]; ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="cancel-button"
                                                >
                                                    Cancel Booking
                                                </button>

                                            </form>

                                        <?php } else { ?>

                                            -

                                        <?php } ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

                <p class="notice">
                    You can cancel confirmed bookings before the show starts.
                    Cancellation does not automatically refund your payment.
                </p>

            <?php } ?>


            <div class="history-footer">

                <a
                    href="<?php echo CINEVERSE_BASE_URL; ?>/views/customer/customer_dashboard.php"
                    class="back-button"
                >
                    Back to Dashboard
                </a>

            </div>

        </section>

    </main>

</body>

</html>
