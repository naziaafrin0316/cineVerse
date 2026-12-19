<?php

require_once __DIR__ . "/dbConnect.php";


// Display and Search Booking History
function getBookingHistory(string $searchTerm = ""): array
{
    global $conn;

    $sql = "SELECT
                b.booking_id,
                b.booking_date,
                c.customer_name,
                c.customer_email,
                c.customer_phone,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name,
                GROUP_CONCAT(
                    DISTINCT s.seat_number
                    ORDER BY s.seat_number
                    SEPARATOR ', '
                ) AS seat_numbers,
                p.payment_method,
                p.amount,
                p.payment_date,
                CASE
                    WHEN p.payment_id IS NULL THEN 'Unpaid'
                    ELSE p.payment_status
                END AS payment_status

            FROM booking b
            INNER JOIN customer c
                ON b.customer_id = c.customer_id
            INNER JOIN movie_show ms
                ON b.show_id = ms.show_id
            INNER JOIN movie m
                ON ms.movie_id = m.movie_id
            INNER JOIN hall h
                ON ms.hall_id = h.hall_id
            LEFT JOIN booking_seat bs
                ON b.booking_id = bs.booking_id
            LEFT JOIN seat s
                ON bs.seat_id = s.seat_id
            LEFT JOIN payment p
                ON b.booking_id = p.booking_id

            WHERE
                CAST(b.booking_id AS CHAR) LIKE ?
                OR c.customer_name LIKE ?
                OR c.customer_email LIKE ?
                OR c.customer_phone LIKE ?
                OR m.movie_name LIKE ?

            GROUP BY
                b.booking_id,
                b.booking_date,
                c.customer_name,
                c.customer_email,
                c.customer_phone,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name,
                p.payment_id,
                p.payment_method,
                p.amount,
                p.payment_date,
                p.payment_status

            ORDER BY b.booking_date DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    $search = "%" . $searchTerm . "%";

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $search,
        $search,
        $search,
        $search,
        $search
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $bookingList = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $bookingList[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $bookingList;
}


// Get One Booking by ID
function getBookingById(int $bookingId)
{
    global $conn;

    $sql = "SELECT
                booking_id,
                booking_date,
                customer_id,
                show_id,
                booking_status
            FROM booking
            WHERE booking_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $bookingId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $booking = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $booking;
}


// Get Seats and Their Booking Status for a Showtime
function getSeatsForShowtime(int $showId, int $hallId): array
{
    global $conn;

    $sql = "SELECT
                s.seat_id,
                s.seat_number,
                s.hall_id,
                CASE
                    WHEN EXISTS (
                        SELECT 1
                        FROM booking_seat bs
                        INNER JOIN booking b
                            ON bs.booking_id = b.booking_id
                        WHERE bs.seat_id = s.seat_id
                        AND b.show_id = ?
                        AND LOWER(COALESCE(b.booking_status, 'confirmed'))
                            NOT IN ('cancelled', 'canceled')
                    )
                    THEN 1
                    ELSE 0
                END AS is_booked
            FROM seat s
            WHERE s.hall_id = ?
            ORDER BY s.seat_number ASC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    mysqli_stmt_bind_param($stmt, "ii", $showId, $hallId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $seatList = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $seatList[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $seatList;
}


// Create a Confirmed Booking and a Successful Payment
function createCustomerBooking(
    int $customerId,
    int $showId,
    array $seatIds,
    string $paymentMethod
): array {

    global $conn;

    $allowedMethods = ["bKash", "Card"];

    if (
        $customerId <= 0 ||
        $showId <= 0 ||
        empty($seatIds) ||
        !in_array($paymentMethod, $allowedMethods, true)
    ) {
        return [
            "success" => false,
            "message" => "Invalid booking information."
        ];
    }

    $normalizedSeatIds = [];

    foreach ($seatIds as $seatId) {

        $validatedId = filter_var($seatId, FILTER_VALIDATE_INT);

        if ($validatedId === false || $validatedId <= 0) {
            return [
                "success" => false,
                "message" => "Invalid seat selection."
            ];
        }

        $normalizedSeatIds[] = (int)$validatedId;
    }

    $seatIds = array_values(array_unique($normalizedSeatIds));

    if (empty($seatIds)) {
        return [
            "success" => false,
            "message" => "Please select at least one seat."
        ];
    }

    try {

        mysqli_begin_transaction($conn);

        // Lock the showtime while this booking is processed.
        $showSql = "SELECT
                        ms.show_id,
                        ms.movie_id,
                        ms.hall_id,
                        ms.ticket_price,
                        ms.show_date,
                        ms.show_end_datetime,
                        m.movie_name
                    FROM movie_show ms
                    INNER JOIN movie m
                        ON ms.movie_id = m.movie_id
                    WHERE ms.show_id = ?
                    AND m.movie_status = 'Now Showing'
                    AND m.available = 1
                    AND ms.show_date >= CURDATE()
                    AND (
                        ms.show_end_datetime IS NULL
                        OR ms.show_end_datetime >= NOW()
                    )
                    LIMIT 1
                    FOR UPDATE";

        $showStmt = mysqli_prepare($conn, $showSql);

        if (!$showStmt) {
            throw new RuntimeException("Unable to check the showtime.");
        }

        mysqli_stmt_bind_param($showStmt, "i", $showId);
        mysqli_stmt_execute($showStmt);

        $showResult = mysqli_stmt_get_result($showStmt);
        $show = mysqli_fetch_assoc($showResult);

        mysqli_stmt_close($showStmt);

        if (!$show) {
            throw new RuntimeException("This showtime is no longer available.");
        }

        $hallId = (int)$show["hall_id"];
        $ticketPrice = (float)$show["ticket_price"];
        $seatNumbers = [];

        // Validate every selected seat against the selected hall.
        foreach ($seatIds as $seatId) {

            $seatSql = "SELECT seat_number
                        FROM seat
                        WHERE seat_id = ?
                        AND hall_id = ?
                        FOR UPDATE";

            $seatStmt = mysqli_prepare($conn, $seatSql);

            if (!$seatStmt) {
                throw new RuntimeException("Unable to check seat details.");
            }

            mysqli_stmt_bind_param($seatStmt, "ii", $seatId, $hallId);
            mysqli_stmt_execute($seatStmt);

            $seatResult = mysqli_stmt_get_result($seatStmt);
            $seat = mysqli_fetch_assoc($seatResult);

            mysqli_stmt_close($seatStmt);

            if (!$seat) {
                throw new RuntimeException(
                    "A selected seat does not belong to this hall."
                );
            }

            // Check whether this seat is already booked for this show.
            $checkSql = "SELECT b.booking_id
                         FROM booking_seat bs
                         INNER JOIN booking b
                            ON bs.booking_id = b.booking_id
                         WHERE bs.seat_id = ?
                         AND b.show_id = ?
                         AND LOWER(COALESCE(b.booking_status, 'confirmed'))
                             NOT IN ('cancelled', 'canceled')
                         LIMIT 1
                         FOR UPDATE";

            $checkStmt = mysqli_prepare($conn, $checkSql);

            if (!$checkStmt) {
                throw new RuntimeException("Unable to verify seat availability.");
            }

            mysqli_stmt_bind_param($checkStmt, "ii", $seatId, $showId);
            mysqli_stmt_execute($checkStmt);

            $checkResult = mysqli_stmt_get_result($checkStmt);
            $existingBooking = mysqli_fetch_assoc($checkResult);

            mysqli_stmt_close($checkStmt);

            if ($existingBooking) {
                throw new RuntimeException(
                    "Seat " . $seat["seat_number"] . " has already been booked."
                );
            }

            $seatNumbers[] = $seat["seat_number"];
        }

        // Calculate the total using the database ticket price.
        $amount = $ticketPrice * count($seatIds);

        // Save the booking as confirmed.
        $bookingStatus = "confirmed";

        $bookingSql = "INSERT INTO booking
                       (customer_id, show_id, booking_status)
                       VALUES (?, ?, ?)";

        $bookingStmt = mysqli_prepare($conn, $bookingSql);

        if (!$bookingStmt) {
            throw new RuntimeException("Unable to create the booking.");
        }

        mysqli_stmt_bind_param(
            $bookingStmt,
            "iis",
            $customerId,
            $showId,
            $bookingStatus
        );

        if (!mysqli_stmt_execute($bookingStmt)) {
            throw new RuntimeException("Unable to save the booking.");
        }

        $bookingId = mysqli_insert_id($conn);

        mysqli_stmt_close($bookingStmt);

        // Assign selected seats to the booking.
        $seatInsertSql = "INSERT INTO booking_seat
                          (booking_id, seat_id)
                          VALUES (?, ?)";

        $seatInsertStmt = mysqli_prepare($conn, $seatInsertSql);

        if (!$seatInsertStmt) {
            throw new RuntimeException("Unable to prepare seat assignment.");
        }

        foreach ($seatIds as $seatId) {

            mysqli_stmt_bind_param(
                $seatInsertStmt,
                "ii",
                $bookingId,
                $seatId
            );

            if (!mysqli_stmt_execute($seatInsertStmt)) {
                throw new RuntimeException("Unable to save the selected seats.");
            }
        }

        mysqli_stmt_close($seatInsertStmt);

        // Generate an internal receipt reference for the demo payment.
        $paymentReference = "CVPAY-" .
            date("YmdHis") . "-" .
            strtoupper(bin2hex(random_bytes(4)));

        $paymentStatus = "paid";

        // Save the payment as completed.
        $paymentSql = "INSERT INTO payment
                       (
                           booking_id,
                           payment_method,
                           amount,
                           payment_reference,
                           payment_status
                       )
                       VALUES (?, ?, ?, ?, ?)";

        $paymentStmt = mysqli_prepare($conn, $paymentSql);

        if (!$paymentStmt) {
            throw new RuntimeException("Unable to prepare payment record.");
        }

        mysqli_stmt_bind_param(
            $paymentStmt,
            "isdss",
            $bookingId,
            $paymentMethod,
            $amount,
            $paymentReference,
            $paymentStatus
        );

        if (!mysqli_stmt_execute($paymentStmt)) {
            throw new RuntimeException("Unable to save payment record.");
        }

        mysqli_stmt_close($paymentStmt);

        // All booking, seat and payment records are saved together.
        mysqli_commit($conn);

        return [
            "success" => true,
            "booking_id" => $bookingId,
            "movie_name" => $show["movie_name"],
            "seat_numbers" => $seatNumbers,
            "ticket_price" => $ticketPrice,
            "amount" => $amount,
            "payment_method" => $paymentMethod,
            "payment_reference" => $paymentReference,
            "payment_status" => "paid"
        ];
    } catch (Throwable $e) {

        mysqli_rollback($conn);

        error_log("CineVerse booking error: " . $e->getMessage());

        return [
            "success" => false,
            "message" => $e instanceof RuntimeException
                ? $e->getMessage()
                : "Unable to complete the booking. Please try again."
        ];
    }
}


// Get Booking Confirmation for the Logged-in Customer

function getCustomerBookingConfirmation(
    int $bookingId,
    int $customerId
): ?array {

    global $conn;

    $sql = "SELECT
                b.booking_id,
                b.booking_date,
                b.booking_status,
                c.customer_name,
                c.customer_email,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name,
                v.venue_name,
                p.payment_method,
                p.amount,
                p.payment_reference,
                p.payment_status,
                p.payment_date,
                GROUP_CONCAT(
                    DISTINCT s.seat_number
                    ORDER BY s.seat_number
                    SEPARATOR ', '
                ) AS seats
            FROM booking b
            INNER JOIN customer c
                ON b.customer_id = c.customer_id
            INNER JOIN movie_show ms
                ON b.show_id = ms.show_id
            INNER JOIN movie m
                ON ms.movie_id = m.movie_id
            INNER JOIN hall h
                ON ms.hall_id = h.hall_id
            LEFT JOIN venue v
                ON h.venue_id = v.venue_id
            LEFT JOIN booking_seat bs
                ON b.booking_id = bs.booking_id
            LEFT JOIN seat s
                ON bs.seat_id = s.seat_id
            LEFT JOIN payment p
                ON b.booking_id = p.booking_id
            WHERE b.booking_id = ?
            AND b.customer_id = ?
            GROUP BY
                b.booking_id,
                b.booking_date,
                b.booking_status,
                c.customer_name,
                c.customer_email,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name,
                v.venue_name,
                p.payment_method,
                p.amount,
                p.payment_reference,
                p.payment_status,
                p.payment_date
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "ii", $bookingId, $customerId);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $booking = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $booking ?: null;
}



// Get Payment History for One Customer
function getCustomerPaymentHistory(int $customerId): array
{
    global $conn;

    $sql = "SELECT
                p.payment_id,
                p.booking_id,
                p.payment_method,
                p.amount,
                p.payment_date,
                p.payment_reference,
                p.payment_status,
                b.booking_status,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name,
                GROUP_CONCAT(
                    DISTINCT s.seat_number
                    ORDER BY s.seat_number
                    SEPARATOR ', '
                ) AS seat_numbers
            FROM payment p
            INNER JOIN booking b
                ON p.booking_id = b.booking_id
            INNER JOIN movie_show ms
                ON b.show_id = ms.show_id
            INNER JOIN movie m
                ON ms.movie_id = m.movie_id
            INNER JOIN hall h
                ON ms.hall_id = h.hall_id
            LEFT JOIN booking_seat bs
                ON b.booking_id = bs.booking_id
            LEFT JOIN seat s
                ON bs.seat_id = s.seat_id
            WHERE b.customer_id = ?
            GROUP BY
                p.payment_id,
                p.booking_id,
                p.payment_method,
                p.amount,
                p.payment_date,
                p.payment_reference,
                p.payment_status,
                b.booking_status,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name
            ORDER BY p.payment_date DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    mysqli_stmt_bind_param($stmt, "i", $customerId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $payments = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $payments[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $payments;
}


// Get All Payment History for Admin
function getAllPaymentHistory(): array
{
    global $conn;

    $sql = "SELECT
                p.payment_id,
                p.booking_id,
                p.payment_method,
                p.amount,
                p.payment_date,
                p.payment_reference,
                p.payment_status,
                b.booking_status,
                c.customer_name,
                c.customer_email,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name,
                GROUP_CONCAT(
                    DISTINCT s.seat_number
                    ORDER BY s.seat_number
                    SEPARATOR ', '
                ) AS seat_numbers
            FROM payment p
            INNER JOIN booking b
                ON p.booking_id = b.booking_id
            INNER JOIN customer c
                ON b.customer_id = c.customer_id
            INNER JOIN movie_show ms
                ON b.show_id = ms.show_id
            INNER JOIN movie m
                ON ms.movie_id = m.movie_id
            INNER JOIN hall h
                ON ms.hall_id = h.hall_id
            LEFT JOIN booking_seat bs
                ON b.booking_id = bs.booking_id
            LEFT JOIN seat s
                ON bs.seat_id = s.seat_id
            GROUP BY
                p.payment_id,
                p.booking_id,
                p.payment_method,
                p.amount,
                p.payment_date,
                p.payment_reference,
                p.payment_status,
                b.booking_status,
                c.customer_name,
                c.customer_email,
                m.movie_name,
                ms.show_date,
                ms.show_time,
                h.hall_name
            ORDER BY p.payment_date DESC";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        return [];
    }

    $payments = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $payments[] = $row;
    }

    return $payments;
}
