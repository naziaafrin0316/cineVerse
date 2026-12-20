
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["staff_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "staff"
) {
    header("Location: /cineVerse/cineVerse/views/staff/staff_login.php");
    exit;
}


// Receive Controller Data
$movieList = is_array($GLOBALS["movieList"] ?? null)
    ? $GLOBALS["movieList"] : [];

$hallList = is_array($GLOBALS["hallList"] ?? null)
    ? $GLOBALS["hallList"] : [];

$showtimeList = is_array($GLOBALS["showtimeList"] ?? null)
    ? $GLOBALS["showtimeList"] : [];

$selectedShowtime = is_array($GLOBALS["selectedShowtime"] ?? null)
    ? $GLOBALS["selectedShowtime"] : [];

$selectedShowId = $GLOBALS["selectedShowId"] ?? 0;
$searchTerm = $GLOBALS["searchTerm"] ?? "";
$error = $GLOBALS["error"] ?? "";
$success = $GLOBALS["success"] ?? "";

$values = is_array($GLOBALS["values"] ?? null)
    ? $GLOBALS["values"] : [];


// Determine Editing Mode
$isEditing = !empty($selectedShowtime);


// Read Existing Time Range
$storedRange = (string) ($selectedShowtime["show_time"] ?? "");

$timeParts = explode("-", $storedRange, 2);

$defaultStartTime = trim($timeParts[0] ?? "");
$defaultEndTime = trim($timeParts[1] ?? "");

$startTimeValue = $values["start_time"] ?? $defaultStartTime;
$endTimeValue = $values["end_time"] ?? $defaultEndTime;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Showtime - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

</head>

<body>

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

            <a href="/cineVerse/cineVerse/controllers/manageShowtimes.php" class="active">
                Manage Showtime
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageBookingHistory.php">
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


    <div class="main-content">

        <div class="form-container">

            <h1>
                <?php echo $isEditing ? "Update Showtime" : "Add Showtime"; ?>
            </h1>


            <?php if ($error !== "") { ?>

                <p style="color: #e50914; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php } ?>


            <?php if ($success !== "") { ?>

                <p style="color: green; text-align: center;">
                    <?php echo htmlspecialchars($success); ?>
                </p>

            <?php } ?>


            <form
                method="POST"
                action="/cineVerse/cineVerse/controllers/manageShowtimes.php"
            >

                <input
                    type="hidden"
                    name="action"
                    value="<?php echo $isEditing ? "update" : "add"; ?>"
                >


                <?php if ($isEditing) { ?>

                    <input
                        type="hidden"
                        name="show_id"
                        value="<?php echo (int) $selectedShowtime["show_id"]; ?>"
                    >

                <?php } ?>


                <label for="movie_id">Select Movie:</label>

                <select id="movie_id" name="movie_id" required>

                    <option value="">Choose Movie</option>

                    <?php foreach ($movieList as $movie) {

                        $movieValue = $values["movie_id"]
                            ?? ($selectedShowtime["movie_id"] ?? "");

                    ?>

                        <option
                            value="<?php echo (int) $movie["movie_id"]; ?>"
                            <?php
                            echo ((string) $movieValue === (string) $movie["movie_id"])
                                ? "selected"
                                : "";
                            ?>
                        >

                            <?php echo htmlspecialchars($movie["movie_name"]); ?>

                        </option>

                    <?php } ?>

                </select>


                <label for="hall_id">Select Hall:</label>

                <select id="hall_id" name="hall_id" required>

                    <option value="">Choose Hall</option>

                    <?php foreach ($hallList as $hall) {

                        $hallValue = $values["hall_id"]
                            ?? ($selectedShowtime["hall_id"] ?? "");

                    ?>

                        <option
                            value="<?php echo (int) $hall["hall_id"]; ?>"
                            <?php
                            echo ((string) $hallValue === (string) $hall["hall_id"])
                                ? "selected"
                                : "";
                            ?>
                        >

                            <?php

                            echo htmlspecialchars(
                                $hall["hall_name"] .
                                " - " .
                                ($hall["venue_name"] ?? "Venue not assigned")
                            );

                            ?>

                        </option>

                    <?php } ?>

                </select>


                <label for="show_date">Show Date:</label>

                <input
                    type="date"
                    id="show_date"
                    name="show_date"
                    min="<?php echo date("Y-m-d"); ?>"
                    value="<?php
                        echo htmlspecialchars(
                            $values["show_date"]
                            ?? ($selectedShowtime["show_date"] ?? "")
                        );
                    ?>"
                    required
                >


                <label for="start_time">Start Time:</label>

                <input
                    type="time"
                    id="start_time"
                    name="start_time"
                    value="<?php echo htmlspecialchars($startTimeValue); ?>"
                    required
                >


                <label for="end_time">End Time:</label>

                <input
                    type="time"
                    id="end_time"
                    name="end_time"
                    value="<?php echo htmlspecialchars($endTimeValue); ?>"
                    required
                >


                <label for="ticket_price">Ticket Price:</label>

                <input
                    type="number"
                    id="ticket_price"
                    name="ticket_price"
                    min="1"
                    max="999999"
                    step="0.01"
                    value="<?php
                        echo htmlspecialchars(
                            $values["ticket_price"]
                            ?? ($selectedShowtime["ticket_price"] ?? "")
                        );
                    ?>"
                    required
                >


                <input
                    type="submit"
                    value="<?php echo $isEditing ? "Update Showtime" : "Add Showtime"; ?>"
                >

            </form>


            <?php if ($isEditing) { ?>

                <p style="text-align: center; margin-top: 15px;">

                    <a
                        href="/cineVerse/cineVerse/controllers/manageShowtimes.php"
                        class="button"
                    >
                        Cancel Update
                    </a>

                </p>

            <?php } ?>

        </div>


        <div class="table-container" style="margin-top: 30px;">

            <h1>Existing Showtimes</h1>


            <form
                method="GET"
                action="/cineVerse/cineVerse/controllers/manageShowtimes.php"
            >

                <input
                    type="text"
                    name="search"
                    placeholder="Search movie, hall or venue"
                    value="<?php echo htmlspecialchars($searchTerm); ?>"
                    style="width: 300px; padding: 10px; border: 1px solid #cccccc; border-radius: 5px;"
                >

                <button type="submit">Search</button>

                <a
                    href="/cineVerse/cineVerse/controllers/manageShowtimes.php"
                    class="button"
                >
                    Show All
                </a>

            </form>

            <br>


            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Movie</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Venue</th>
                        <th>Hall</th>
                        <th>Total Seats</th>
                        <th>Ticket Price</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($showtimeList) > 0) { ?>

                        <?php foreach ($showtimeList as $show) { ?>

                            <tr>

                                <td>
                                    <?php echo (int) $show["show_id"]; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($show["movie_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($show["show_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($show["show_time"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($show["venue_name"] ?? "Not assigned"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($show["hall_name"]); ?>
                                </td>

                                <td>
                                    <?php echo (int) $show["total_seats"]; ?>
                                </td>

                                <td>
                                    <?php echo number_format((float) $show["ticket_price"], 2); ?>
                                </td>

                                <td>

                                    <a
                                        href="/cineVerse/cineVerse/controllers/manageShowtimes.php?show_id=<?php echo (int) $show["show_id"]; ?>"
                                        class="button"
                                    >
                                        Edit
                                    </a>


                                    <form
                                        method="POST"
                                        action="/cineVerse/cineVerse/controllers/manageShowtimes.php"
                                        onsubmit="return confirm('Are you sure you want to delete this showtime?');"
                                        style="margin-top: 8px;"
                                    >

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="delete"
                                        >

                                        <input
                                            type="hidden"
                                            name="show_id"
                                            value="<?php echo (int) $show["show_id"]; ?>"
                                        >

                                        <button type="submit">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="9" style="text-align: center;">
                                No showtimes found.
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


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
