
<?php

require_once __DIR__ . "/dbConnect.php";


// Display and Search Showtimes
function getShowtimeList($searchTerm = "")
{
    global $conn;

    $sql = "SELECT
                ms.show_id,
                ms.show_date,
                ms.show_time,
                ms.show_end_datetime,
                ms.ticket_price,
                ms.movie_id,
                ms.hall_id,
                m.movie_name,
                h.hall_name,
                h.total_seats,
                v.venue_name
            FROM movie_show ms
            INNER JOIN movie m ON ms.movie_id = m.movie_id
            INNER JOIN hall h ON ms.hall_id = h.hall_id
            LEFT JOIN venue v ON h.venue_id = v.venue_id
            WHERE m.movie_name LIKE ?
               OR h.hall_name LIKE ?
               OR v.venue_name LIKE ?
            ORDER BY ms.show_date DESC, ms.show_time ASC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    $search = "%" . $searchTerm . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $search,
        $search,
        $search
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $showtimeList = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $showtimeList[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $showtimeList;
}


// Get One Showtime
function getShowtimeById($showId)
{
    global $conn;

    $sql = "SELECT *
            FROM movie_show
            WHERE show_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $showId);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $showtime = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $showtime;
}


// Get Available Movies
function getMoviesForShowtime()
{
    global $conn;

    $sql = "SELECT movie_id, movie_name
            FROM movie
            WHERE available = 1
            ORDER BY movie_name";

    $result = mysqli_query($conn, $sql);

    $movies = [];

    if ($result) {

        while ($row = mysqli_fetch_assoc($result)) {
            $movies[] = $row;
        }

    }

    return $movies;
}


// Get Halls and Their Venues
function getHallsForShowtime()
{
    global $conn;

    $sql = "SELECT
                h.hall_id,
                h.hall_name,
                h.total_seats,
                v.venue_name
            FROM hall h
            LEFT JOIN venue v ON h.venue_id = v.venue_id
            ORDER BY h.hall_name";

    $result = mysqli_query($conn, $sql);

    $halls = [];

    if ($result) {

        while ($row = mysqli_fetch_assoc($result)) {
            $halls[] = $row;
        }

    }

    return $halls;
}


// Check Duplicate Showtime
function showtimeExists($hallId, $showDate, $showTime, $excludeShowId = 0)
{
    global $conn;

    $sql = "SELECT show_id
            FROM movie_show
            WHERE hall_id = ?
              AND show_date = ?
              AND show_time = ?
              AND show_id != ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return true;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "issi",
        $hallId,
        $showDate,
        $showTime,
        $excludeShowId
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $exists = mysqli_num_rows($result) > 0;

    mysqli_stmt_close($stmt);

    return $exists;
}


// Add Showtime
function addShowtime(
    $showDate,
    $showTime,
    $showEndDateTime,
    $ticketPrice,
    $movieId,
    $hallId
) {
    global $conn;

    $sql = "INSERT INTO movie_show
            (
                show_date,
                show_time,
                show_end_datetime,
                ticket_price,
                movie_id,
                hall_id
            )
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssdii",
        $showDate,
        $showTime,
        $showEndDateTime,
        $ticketPrice,
        $movieId,
        $hallId
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}


// Update Showtime
function updateShowtime(
    $showId,
    $showDate,
    $showTime,
    $showEndDateTime,
    $ticketPrice,
    $movieId,
    $hallId
) {
    global $conn;

    $sql = "UPDATE movie_show
            SET show_date = ?,
                show_time = ?,
                show_end_datetime = ?,
                ticket_price = ?,
                movie_id = ?,
                hall_id = ?
            WHERE show_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssdiii",
        $showDate,
        $showTime,
        $showEndDateTime,
        $ticketPrice,
        $movieId,
        $hallId,
        $showId
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}


// Check Whether a Showtime Has Bookings
function showtimeHasBookings($showId)
{
    global $conn;

    $sql = "SELECT booking_id
            FROM booking
            WHERE show_id = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return true;
    }

    mysqli_stmt_bind_param($stmt, "i", $showId);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $hasBookings = mysqli_num_rows($result) > 0;

    mysqli_stmt_close($stmt);

    return $hasBookings;
}


// Delete Showtime
function deleteShowtime($showId)
{
    global $conn;

    if (showtimeHasBookings($showId)) {
        return false;
    }

    $sql = "DELETE FROM movie_show
            WHERE show_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $showId);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

?>
