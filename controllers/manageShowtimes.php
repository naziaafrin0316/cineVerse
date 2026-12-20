
<?php

session_start();

if (
    !isset($_SESSION["staff_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "staff"
) {
    header("Location: ../views/staff/staff_login.php");
    exit;
}

require_once __DIR__ . "/../models/showtimeModel.php";


// Load Dropdown Data
$movieList = getMoviesForShowtime();
$hallList = getHallsForShowtime();


// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    $showId = (int) ($_POST["show_id"] ?? 0);
    $movieId = (int) ($_POST["movie_id"] ?? 0);
    $hallId = (int) ($_POST["hall_id"] ?? 0);

    $showDate = trim($_POST["show_date"] ?? "");
    $startTime = trim($_POST["start_time"] ?? "");
    $endTime = trim($_POST["end_time"] ?? "");
    $ticketPrice = trim($_POST["ticket_price"] ?? "");

    $error = "";


    // Delete Showtime
    if ($action === "delete") {

        $existingShow = getShowtimeById($showId);

        if (!$existingShow) {

            $_SESSION["showtime_error"] = "Showtime not found.";

        }
        else if (showtimeHasBookings($showId)) {

            $_SESSION["showtime_error"] =
                "This showtime cannot be deleted because it has customer bookings.";

        }
        else if (deleteShowtime($showId)) {

            $_SESSION["showtime_success"] =
                "Showtime deleted successfully!";

        }
        else {

            $_SESSION["showtime_error"] =
                "Unable to delete showtime.";

        }

        header("Location: manageShowtimes.php");
        exit;

    }


    // Validate Action
    if (!in_array($action, ["add", "update"], true)) {

        $error = "Invalid action.";

    }


    // Validate Selected Movie
    $validMovie = false;

    foreach ($movieList as $movie) {

        if ((int) $movie["movie_id"] === $movieId) {
            $validMovie = true;
            break;
        }

    }

    if ($error === "" && !$validMovie) {
        $error = "Please select a valid available movie.";
    }


    // Validate Selected Hall
    $validHall = false;

    foreach ($hallList as $hall) {

        if ((int) $hall["hall_id"] === $hallId) {
            $validHall = true;
            break;
        }

    }

    if ($error === "" && !$validHall) {
        $error = "Please select a valid hall.";
    }


    // Validate Date
    if ($error === "") {

        $dateObject = DateTime::createFromFormat("!Y-m-d", $showDate);

        if (
            !$dateObject ||
            $dateObject->format("Y-m-d") !== $showDate ||
            $showDate < date("Y-m-d")
        ) {

            $error = "Please select a valid future show date.";

        }

    }


    // Validate Start and End Time
    $timePattern = "/^([01]\d|2[0-3]):([0-5]\d)$/";

    if (
        $error === "" &&
        (
            !preg_match($timePattern, $startTime) ||
            !preg_match($timePattern, $endTime)
        )
    ) {

        $error = "Please enter valid start and end times.";

    }
    else if ($error === "" && $endTime <= $startTime) {

        $error = "End time must be later than start time.";

    }


    // Validate Ticket Price
    if (
        $error === "" &&
        (
            !is_numeric($ticketPrice) ||
            (float) $ticketPrice <= 0 ||
            (float) $ticketPrice > 999999
        )
    ) {

        $error = "Enter a valid ticket price.";

    }


    // Prepare Time Values
    $showTimeRange = $startTime . "-" . $endTime;

    $showEndDateTime = (
        $showDate !== "" && preg_match($timePattern, $endTime)
    ) ? $showDate . " " . $endTime . ":00" : "";


    // Check Update Request
    if ($error === "" && $action === "update") {

        $existingShow = getShowtimeById($showId);

        if (!$existingShow) {

            $error = "Selected showtime does not exist.";

        }
        else if (showtimeHasBookings($showId)) {

            $error =
                "This showtime cannot be changed because it has customer bookings.";

        }

    }


    // Check Duplicate Showtime
    if ($error === "") {

        if (
            showtimeExists(
                $hallId,
                $showDate,
                $showTimeRange,
                $showId
            )
        ) {

            $error =
                "This showtime already exists in the selected hall, date and time.";

        }

    }


    // Save Showtime
    if ($error === "") {

        if ($action === "add") {

            $result = addShowtime(
                $showDate,
                $showTimeRange,
                $showEndDateTime,
                (float) $ticketPrice,
                $movieId,
                $hallId
            );

            if ($result) {

                $_SESSION["showtime_success"] =
                    "Showtime added successfully!";

            }
            else {

                $error = "Unable to add showtime.";

            }

        }
        else {

            $result = updateShowtime(
                $showId,
                $showDate,
                $showTimeRange,
                $showEndDateTime,
                (float) $ticketPrice,
                $movieId,
                $hallId
            );

            if ($result) {

                $_SESSION["showtime_success"] =
                    "Showtime updated successfully!";

            }
            else {

                $error = "Unable to update showtime.";

            }

        }

    }


    // Preserve Form Values on Error
    if ($error !== "") {

        $_SESSION["showtime_error"] = $error;

        $_SESSION["showtime_values"] = $_POST;

        $redirect = "manageShowtimes.php";

        if ($action === "update" && $showId > 0) {
            $redirect .= "?show_id=" . $showId;
        }

        header("Location: " . $redirect);
        exit;

    }


    header("Location: manageShowtimes.php");
    exit;

}


// Load Search Results
$searchTerm = trim($_GET["search"] ?? "");

$showtimeList = getShowtimeList($searchTerm);


// Load Selected Showtime
$selectedShowId = (int) ($_GET["show_id"] ?? 0);

$selectedShowtime = [];

if ($selectedShowId > 0) {

    $selectedShowtime = getShowtimeById($selectedShowId);

    if (!is_array($selectedShowtime)) {
        $selectedShowtime = [];
    }

}


// Retrieve Messages
$error = $_SESSION["showtime_error"] ?? "";
$success = $_SESSION["showtime_success"] ?? "";
$values = $_SESSION["showtime_values"] ?? [];

if (!is_array($values)) {
    $values = [];
}

unset($_SESSION["showtime_error"]);
unset($_SESSION["showtime_success"]);
unset($_SESSION["showtime_values"]);


// Load View
require_once __DIR__ . "/../views/staff/manage_showtime.php";

?>
