
<?php

require_once __DIR__ . "/dbConnect.php";


function customerEmailExists(string $email): bool
{
    global $conn;

    $sql = "SELECT customer_id FROM customer
            WHERE customer_email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return true;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $exists = ($result && $result->num_rows > 0);

    $stmt->close();

    return $exists;
}


function registerCustomer(
    string $name,
    string $email,
    string $phone,
    string $gender,
    string $passwordHash
): bool {
    global $conn;

    $status = "active";

    $sql = "INSERT INTO customer
            (customer_name, customer_email, customer_phone, gender, password, status)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "ssssss",
        $name,
        $email,
        $phone,
        $gender,
        $passwordHash,
        $status
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}


function getCustomerByEmail(string $email): ?array
{
    global $conn;

    $sql = "SELECT
                customer_id,
                customer_name,
                customer_email,
                customer_phone,
                gender,
                password,
                status
            FROM customer
            WHERE customer_email = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();

    $stmt->close();

    return $customer ?: null;
}


function updateCustomerPassword(int $customerId, string $newPasswordHash): bool
{
    global $conn;

    $sql = "UPDATE customer
            SET password = ?
            WHERE customer_id = ?";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("si", $newPasswordHash, $customerId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}


// Get Movies by Status
function getCustomerMoviesByStatus(string $status): array
{
    global $conn;

    $allowedStatuses = ["Now Showing", "Upcoming"];

    if (!in_array($status, $allowedStatuses, true)) {
        return [];
    }

    $order = ($status === "Upcoming") ? "ASC" : "DESC";

    $sql = "SELECT
                movie_id,
                movie_name,
                movie_duration,
                thumbnail,
                genre,
                release_date,
                language,
                description,
                movie_status,
                available
            FROM movie
            WHERE movie_status = ?
            AND available = 1
            ORDER BY release_date $order, movie_id DESC";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return [];
    }

    $stmt->bind_param("s", $status);
    $stmt->execute();

    $result = $stmt->get_result();

    $movies = [];

    while ($row = $result->fetch_assoc()) {
        $movies[] = $row;
    }

    $stmt->close();

    return $movies;
}


// Get One Movie for Booking
function getCustomerMovieForBooking(int $movieId): ?array
{
    global $conn;

    $sql = "SELECT
                movie_id,
                movie_name,
                movie_duration,
                thumbnail,
                genre,
                release_date,
                language,
                description
            FROM movie
            WHERE movie_id = ?
            AND movie_status = 'Now Showing'
            AND available = 1
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("i", $movieId);
    $stmt->execute();

    $result = $stmt->get_result();
    $movie = $result->fetch_assoc();

    $stmt->close();

    return $movie ?: null;
}


// Get Future Showtimes for a Movie
function getCustomerShowtimesByMovieId(int $movieId): array
{
    global $conn;

    $sql = "SELECT
                ms.show_id,
                ms.show_date,
                ms.show_time,
                ms.show_end_datetime,
                ms.ticket_price,
                h.hall_id,
                h.hall_name,
                v.venue_id,
                v.venue_name,
                v.venue_address
            FROM movie_show ms
            INNER JOIN movie m
                ON ms.movie_id = m.movie_id
            INNER JOIN hall h
                ON ms.hall_id = h.hall_id
            LEFT JOIN venue v
                ON h.venue_id = v.venue_id
            WHERE ms.movie_id = ?
            AND ms.show_date >= CURDATE()
            AND (
                ms.show_end_datetime IS NULL
                OR ms.show_end_datetime >= NOW()
            )
            AND m.movie_status = 'Now Showing'
            AND m.available = 1
            ORDER BY ms.show_date ASC, ms.show_time ASC";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return [];
    }

    $stmt->bind_param("i", $movieId);
    $stmt->execute();

    $result = $stmt->get_result();

    $showtimes = [];

    while ($row = $result->fetch_assoc()) {
        $showtimes[] = $row;
    }

    $stmt->close();

    return $showtimes;
}


// Get One Valid Showtime
function getCustomerShowtimeById(int $showId, int $movieId): ?array
{
    global $conn;

    $sql = "SELECT
                ms.show_id,
                ms.movie_id,
                ms.show_date,
                ms.show_time,
                ms.show_end_datetime,
                ms.ticket_price,
                m.movie_name,
                h.hall_id,
                h.hall_name,
                v.venue_id,
                v.venue_name,
                v.venue_address
            FROM movie_show ms
            INNER JOIN movie m
                ON ms.movie_id = m.movie_id
            INNER JOIN hall h
                ON ms.hall_id = h.hall_id
            LEFT JOIN venue v
                ON h.venue_id = v.venue_id
            WHERE ms.show_id = ?
            AND ms.movie_id = ?
            AND ms.show_date >= CURDATE()
            AND (
                ms.show_end_datetime IS NULL
                OR ms.show_end_datetime >= NOW()
            )
            AND m.movie_status = 'Now Showing'
            AND m.available = 1
            LIMIT 1";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("ii", $showId, $movieId);
    $stmt->execute();

    $result = $stmt->get_result();
    $showtime = $result->fetch_assoc();

    $stmt->close();

    return $showtime ?: null;
}


// Delete a Customer Account After Password Verification
function deleteCustomerAccount(int $customerId, string $password): bool
{
    global $conn;

    if ($customerId <= 0 || $password === "") {
        return false;
    }

    try {

        mysqli_begin_transaction($conn);

        $selectSql = "SELECT password, status
                      FROM customer
                      WHERE customer_id = ?
                      LIMIT 1
                      FOR UPDATE";

        $selectStmt = mysqli_prepare($conn, $selectSql);

        if (!$selectStmt) {
            throw new RuntimeException("Unable to verify the customer account.");
        }

        mysqli_stmt_bind_param($selectStmt, "i", $customerId);

        if (!mysqli_stmt_execute($selectStmt)) {
            mysqli_stmt_close($selectStmt);
            throw new RuntimeException("Unable to verify the customer account.");
        }

        $result = mysqli_stmt_get_result($selectStmt);
        $customer = mysqli_fetch_assoc($result);

        mysqli_stmt_close($selectStmt);

        if (
            !$customer ||
            strtolower(trim((string)$customer["status"])) !== "active"
        ) {
            mysqli_rollback($conn);
            return false;
        }

        $storedPassword = (string)$customer["password"];

        $passwordMatches = password_verify(
            $password,
            $storedPassword
        );

        // Support older plain-text passwords if any remain.
        $passwordInfo = password_get_info($storedPassword);
        $isAlreadyHashed = ($passwordInfo["algo"] !== null);

        if (
            !$passwordMatches &&
            !$isAlreadyHashed &&
            $storedPassword !== "" &&
            hash_equals($storedPassword, $password)
        ) {
            $passwordMatches = true;
        }

        if (!$passwordMatches) {
            mysqli_rollback($conn);
            return false;
        }

        $deleteSql = "DELETE FROM customer
                      WHERE customer_id = ?";

        $deleteStmt = mysqli_prepare($conn, $deleteSql);

        if (!$deleteStmt) {
            throw new RuntimeException("Unable to delete the customer account.");
        }

        mysqli_stmt_bind_param($deleteStmt, "i", $customerId);

        if (!mysqli_stmt_execute($deleteStmt)) {
            mysqli_stmt_close($deleteStmt);
            throw new RuntimeException("Unable to delete the customer account.");
        }

        $deleted = mysqli_stmt_affected_rows($deleteStmt) === 1;

        mysqli_stmt_close($deleteStmt);

        if (!$deleted) {
            mysqli_rollback($conn);
            return false;
        }

        mysqli_commit($conn);

        return true;

    } catch (Throwable $error) {

        mysqli_rollback($conn);

        error_log(
            "CineVerse customer account deletion error: " .
            $error->getMessage()
        );

        return false;
    }
}

?>
