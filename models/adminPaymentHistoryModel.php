
<?php

require_once __DIR__ . "/dbConnect.php";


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
                COALESCE(c.customer_name, 'Deleted Customer') AS customer_name,
                COALESCE(c.customer_email, 'N/A') AS customer_email,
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

?>
