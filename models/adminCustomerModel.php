
<?php

require_once __DIR__ . "/dbConnect.php";


// Display and Search Customers
function getAdminCustomerList($searchTerm = "")
{
    global $conn;

    $sql = "SELECT customer_id, customer_name, customer_email,
                   customer_phone, gender, status
            FROM customer
            WHERE customer_name LIKE ?
               OR customer_email LIKE ?
               OR customer_phone LIKE ?
            ORDER BY customer_id DESC";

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

    $customerList = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $customerList[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $customerList;
}


// Activate or Deactivate Customer
function updateCustomerStatus($customerId, $status)
{
    global $conn;

    $sql = "UPDATE customer
            SET status = ?
            WHERE customer_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $customerId
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

?>
