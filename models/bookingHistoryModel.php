
<?php

require_once __DIR__ . "/dbConnect.php";


// Display and Search Booking History
function getBookingHistory(string $searchTerm = ""): array
{
    global $conn;

    $sql = "SELECT
                b.booking_id,
                b.booking_date,
                COALESCE(c.customer_name, 'Deleted Customer') AS customer_name,
                COALESCE(c.customer_email, 'N/A') AS customer_email,
                COALESCE(c.customer_phone, 'N/A') AS customer_phone,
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

            LEFT JOIN customer c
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
                OR COALESCE(c.customer_name, 'Deleted Customer') LIKE ?
                OR COALESCE(c.customer_email, '') LIKE ?
                OR COALESCE(c.customer_phone, '') LIKE ?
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

?>
