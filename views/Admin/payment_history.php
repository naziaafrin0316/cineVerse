
<?php

if (
    !isset($_SESSION["admin_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "admin"
) {
    header("Location: /cineVerse/cineVerse/views/login.html");
    exit;
}

$adminName = $_SESSION["admin_name"] ?? "Admin";

$paymentHistory = $GLOBALS["paymentHistory"] ?? [];

if (!is_array($paymentHistory)) {
    $paymentHistory = [];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>All Payments - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f4f4;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 18px 35px;
            background: #222;
            color: white;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #e50914;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #e50914;
        }

        .user {
            color: white;
            font-size: 14px;
        }

        .user a {
            color: #e50914;
            text-decoration: none;
        }

        .main-content {
            width: 100%;
            padding: 30px 20px;
        }

        .history-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        }

        .history-container h1 {
            margin: 0;
            color: #e50914;
            text-align: center;
            font-size: 28px;
        }

        .history-description {
            margin: 12px 0 30px;
            color: #666;
            text-align: center;
        }

        .payment-count {
            margin-bottom: 18px;
            font-weight: bold;
            color: #444;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .history-table {
            width: 100%;
            min-width: 1400px;
            border-collapse: collapse;
            background: white;
        }

        .history-table th {
            padding: 15px 12px;
            background: #e50914;
            color: white;
            text-align: center;
            font-size: 14px;
            white-space: nowrap;
        }

        .history-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
            font-size: 13px;
            white-space: nowrap;
        }

        .history-table tbody tr:nth-child(even) {
            background: #f8f8f8;
        }

        .history-table tbody tr:hover {
            background: #fff0f0;
        }

        .paid-status,
        .confirmed-status {
            color: #198754;
            font-weight: bold;
        }

        .empty-message {
            padding: 40px 20px;
            background: #f8f8f8;
            border-radius: 8px;
            text-align: center;
        }

        .empty-message h3 {
            color: #e50914;
        }

        .history-footer {
            margin-top: 25px;
            text-align: center;
        }

        .back-button {
            display: inline-block;
            padding: 12px 25px;
            background: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-button:hover {
            background: #b20710;
        }

        @media (max-width: 700px) {

            .navbar {
                flex-direction: column;
                padding: 18px;
                text-align: center;
            }

            .nav-links {
                justify-content: center;
            }

            .history-container {
                padding: 18px;
            }

            .history-container h1 {
                font-size: 23px;
            }

        }

    </style>

</head>

<body>

    <nav class="navbar">

        <div class="logo">
            CineVerse
        </div>

        <div class="nav-links">

            <a href="/cineVerse/cineVerse/views/Admin/admin_dashboard.php">
                Dashboard
            </a>

            <a href="/cineVerse/cineVerse/views/Admin/add_staff.php">
                Add Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/updateStaff.php">
                Update Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageStaff.php">
                Manage Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/deleteStaff.php">
                Delete Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageCustomers.php">
                Manage Customers
            </a>

            <a
                href="/cineVerse/cineVerse/controllers/adminPaymentHistory.php"
                class="active"
            >
                All Payments
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($adminName); ?>

            |

            <a href="/cineVerse/cineVerse/controllers/logout.php">
                Logout
            </a>

        </div>

    </nav>


    <main class="main-content">

        <section class="history-container">

            <h1>All Payment Records</h1>

            <p class="history-description">
                View payment records and booking details of all customers.
            </p>


            <?php if (empty($paymentHistory)) { ?>

                <div class="empty-message">

                    <h3>No Payment Records Found</h3>

                    <p>
                        Customer payments will appear here after successful bookings.
                    </p>

                </div>

            <?php } else { ?>

                <div class="payment-count">

                    Total Payment Records:
                    <?php echo count($paymentHistory); ?>

                </div>


                <div class="table-container">

                    <table class="history-table">

                        <thead>

                            <tr>

                                <th>Payment ID</th>
                                <th>Payment Date</th>
                                <th>Booking ID</th>
                                <th>Customer Name</th>
                                <th>Customer Email</th>
                                <th>Movie</th>
                                <th>Show Date</th>
                                <th>Show Time</th>
                                <th>Hall</th>
                                <th>Seats</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Payment Reference</th>
                                <th>Payment Status</th>
                                <th>Booking Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($paymentHistory as $payment) { ?>

                                <tr>

                                    <td>
                                        #<?php echo (int)$payment["payment_id"]; ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo !empty($payment["payment_date"])
                                            ? htmlspecialchars(date("d M Y h:i A", strtotime($payment["payment_date"])))
                                            : "N/A";
                                        ?>
                                    </td>

                                    <td>
                                        #<?php echo (int)$payment["booking_id"]; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["customer_name"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["customer_email"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["movie_name"]); ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo !empty($payment["show_date"])
                                            ? htmlspecialchars(date("d M Y", strtotime($payment["show_date"])))
                                            : "N/A";
                                        ?>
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
                                        ৳<?php echo number_format((float)$payment["amount"], 2); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["payment_method"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($payment["payment_reference"] ?? "N/A"); ?>
                                    </td>

                                    <td class="paid-status">
                                        <?php echo htmlspecialchars(ucfirst($payment["payment_status"])); ?>
                                    </td>

                                    <td class="confirmed-status">
                                        <?php echo htmlspecialchars(ucfirst($payment["booking_status"])); ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } ?>


            <div class="history-footer">

                <a
                    href="/cineVerse/cineVerse/views/Admin/admin_dashboard.php"
                    class="back-button"
                >
                    Back to Dashboard
                </a>

            </div>

        </section>

    </main>

</body>

</html>
