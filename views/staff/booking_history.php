
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["staff_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "staff"
) {
    header("Location: staff_login.php");
    exit;
}


// Receive Data from Controller
$bookingList = is_array($GLOBALS["bookingList"] ?? null)
    ? $GLOBALS["bookingList"]
    : [];

$searchTerm = $GLOBALS["searchTerm"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking History - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

</head>

<body>

    <!-- Navigation Bar -->

    <div class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="/cineVerse/cineVerse/views/staff/staff_dashboard.php">
                Dashboard
            </a>

            <a href="/cineVerse/cineVerse/controllers/addMovie.php">
                Add Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageMovies.php">
                Manage Movies
            </a>

            <a href="/cineVerse/cineVerse/controllers/updateMovie.php">
                Update Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/deleteMovie.php">
                Delete Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageShowtimes.php">
                Manage Showtime
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageBookingHistory.php" class="active">
                Booking History
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($_SESSION["staff_name"]); ?>

            ||

            <a href="/cineVerse/cineVerse/controllers/staffLogout.php">
                Logout
            </a>

        </div>

    </div>


    <!-- Main Content -->

    <div class="main-content">

        <div class="table-container">

            <h1>Customer Booking History</h1>


            <!-- Search Form -->

            <form
                method="GET"
                action="/cineVerse/cineVerse/controllers/manageBookingHistory.php"
            >

                <input
                    type="text"
                    name="search"
                    placeholder="Search by booking ID, customer or movie"
                    value="<?php echo htmlspecialchars($searchTerm); ?>"
                    style="width: 320px; padding: 10px; border: 1px solid #cccccc; border-radius: 5px;"
                >

                <button type="submit">
                    Search
                </button>

                <a
                    href="/cineVerse/cineVerse/controllers/manageBookingHistory.php"
                    class="button"
                >
                    Show All
                </a>

            </form>

            <br>


            <!-- Booking History Table -->

            <table>

                <thead>

                    <tr>

                        <th>Booking ID</th>
                        <th>Booking Date</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Movie</th>
                        <th>Show Date</th>
                        <th>Show Time</th>
                        <th>Hall</th>
                        <th>Seats</th>
                        <th>Payment Method</th>
                        <th>Amount</th>
                        <th>Payment Status</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($bookingList) > 0) { ?>

                        <?php foreach ($bookingList as $booking) { ?>

                            <tr>

                                <td>
                                    <?php echo (int) $booking["booking_id"]; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["booking_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["customer_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["customer_email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["customer_phone"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["movie_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["show_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["show_time"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["hall_name"]); ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $booking["seat_numbers"] ?? "Not assigned"
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $booking["payment_method"] ?? "Not paid"
                                    );
                                    ?>
                                </td>

                                <td>

                                    <?php

                                    if ($booking["amount"] !== null) {
                                        echo number_format((float) $booking["amount"], 2);
                                    } else {
                                        echo "—";
                                    }

                                    ?>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($booking["payment_status"]); ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="13" style="text-align: center;">
                                No booking records found.
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- Footer -->

    <div class="footer">

        <div class="footer-left">

            <h1>CineVerse</h1>

            <p>
                Level 8 of the Bashundhara City Shopping<br>
                Complex at 13/3 Ka, Panthapath, Tejgaon,<br>
                Dhaka 1205
            </p>

        </div>

        <div class="footer-right">

            <h1>Contact</h1>

            <p>cineverse@gmail.com</p>

            <p>017xxxxxxxx</p>

        </div>

    </div>

</body>

</html>
