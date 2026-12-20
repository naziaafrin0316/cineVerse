
<?php

if (!isset($confirmation) || !$confirmation) {
    header("Location: " . CINEVERSE_BASE_URL . "/controllers/customerNowShowing.php");
    exit;
}

function e($value)
{
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Completed - CineVerse</title>

    <link rel="stylesheet" href="<?php echo CINEVERSE_BASE_URL; ?>/views/css/style.css">

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #101010;
            color: #fff;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 18px 30px;
            background: #222;
        }

        .navbar .logo {
            color: #e50914;
            font-size: 24px;
            font-weight: bold;
        }

        .navbar .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .navbar .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .navbar .nav-links a:hover {
            color: #e50914;
        }

        .navbar .user {
            color: white;
            font-size: 14px;
        }

        .navbar .user a {
            color: #e50914;
            text-decoration: none;
        }

        .confirmation-container {
            max-width: 650px;
            margin: 55px auto;
            padding: 35px;
            background: #1c1c1c;
            border-radius: 12px;
            text-align: center;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #168b52;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
        }

        h1 {
            color: #38d996;
            margin-bottom: 10px;
        }

        .receipt {
            margin-top: 30px;
            padding: 22px;
            background: #292929;
            border-radius: 8px;
            text-align: left;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #444;
        }

        .receipt-row:last-child {
            border-bottom: none;
        }

        .receipt-row span:first-child {
            color: #bbb;
        }

        .receipt-row span:last-child {
            text-align: right;
            font-weight: bold;
        }

        .total {
            color: #38d996;
            font-size: 20px;
        }

        .note {
            color: #bbb;
            font-size: 13px;
            margin-top: 22px;
            line-height: 1.6;
        }

        .home-button {
            display: inline-block;
            margin-top: 25px;
            padding: 13px 25px;
            background: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .home-button:hover {
            background: #b80710;
        }

        @media (max-width: 700px) {

            .navbar {
                flex-direction: column;
                text-align: center;
            }

            .navbar .nav-links {
                justify-content: center;
            }

            .confirmation-container {
                margin: 25px 12px;
                padding: 20px;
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
            <?php echo e($_SESSION["customer_name"] ?? "Customer"); ?>

            |

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerLogout.php">
                Logout
            </a>

        </div>

    </nav>


    <div class="confirmation-container">

        <div class="success-icon">✓</div>

        <h1>Payment Completed!</h1>

        <p>Your movie ticket booking has been confirmed successfully.</p>


        <div class="receipt">

            <h2>Booking Receipt</h2>

            <div class="receipt-row">
                <span>Booking ID</span>
                <span><?php echo e($confirmation["booking_id"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Payment Reference</span>
                <span><?php echo e($confirmation["payment_reference"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Movie</span>
                <span><?php echo e($confirmation["movie_name"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Show Date</span>
                <span><?php echo e($confirmation["show_date"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Show Time</span>
                <span><?php echo e($confirmation["show_time"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Hall</span>
                <span><?php echo e($confirmation["hall_name"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Seats</span>
                <span><?php echo e($confirmation["seats"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Payment Method</span>
                <span><?php echo e($confirmation["payment_method"]); ?></span>
            </div>

            <div class="receipt-row">
                <span>Payment Status</span>
                <span>Paid</span>
            </div>

            <div class="receipt-row">
                <span>Booking Status</span>
                <span>Confirmed</span>
            </div>

            <div class="receipt-row">
                <span>Total Amount</span>
                <span class="total">
                    ৳<?php echo number_format((float) $confirmation["amount"], 2); ?>
                </span>
            </div>

        </div>


        <p class="note">
            This is a simulated payment for the CineVerse academic project.
            No real money has been transferred.
        </p>


        <a
            href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerNowShowing.php"
            class="home-button"
        >
            Back to Movies
        </a>

    </div>

</body>

</html>
