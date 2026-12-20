<?php

require_once __DIR__ . "/dbConnect.php";

function cancelCustomerBooking(int $bookingId, int $customerId): bool
{
    global $conn;

    if ($bookingId <= 0 || $customerId <= 0) {
        return false;
    }

    $sql = "UPDATE booking b
            INNER JOIN movie_show ms
                ON b.show_id = ms.show_id
            SET b.booking_status = 'cancelled'
            WHERE b.booking_id = ?
              AND b.customer_id = ?
              AND b.booking_status = 'confirmed'
              AND STR_TO_DATE(
                    CONCAT(
                        ms.show_date,
                        ' ',
                        SUBSTRING_INDEX(ms.show_time, '-', 1)
                    ),
                    '%Y-%m-%d %H:%i'
                  ) > NOW()";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "ii", $bookingId, $customerId);

    $success = mysqli_stmt_execute($stmt);
    $updated = $success && mysqli_stmt_affected_rows($stmt) === 1;

    mysqli_stmt_close($stmt);

    return $updated;
}


function getCancellableCustomerBookingIds(int $customerId): array
{
    global $conn;

    $sql = "SELECT b.booking_id
            FROM booking b
            INNER JOIN movie_show ms
                ON b.show_id = ms.show_id
            WHERE b.customer_id = ?
              AND b.booking_status = 'confirmed'
              AND STR_TO_DATE(
                    CONCAT(
                        ms.show_date,
                        ' ',
                        SUBSTRING_INDEX(ms.show_time, '-', 1)
                    ),
                    '%Y-%m-%d %H:%i'
                  ) > NOW()";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    mysqli_stmt_bind_param($stmt, "i", $customerId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $bookingIds = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $bookingIds[] = (int) $row["booking_id"];
    }

    mysqli_stmt_close($stmt);

    return $bookingIds;
}

?>