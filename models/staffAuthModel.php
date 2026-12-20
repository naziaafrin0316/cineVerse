
<?php

require_once __DIR__ . "/dbConnect.php";


// Find Staff by Email
function getStaffByEmailForLogin($email)
{
    global $conn;

    $sql = "SELECT staff_id, staff_name, staff_email,
                   password, status
            FROM staff
            WHERE staff_email = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $staff = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $staff;
}


// Upgrade an Old Plain-Text Password to a Secure Hash
function updateStaffLoginPassword($staffId, $passwordHash)
{
    global $conn;

    $sql = "UPDATE staff SET password = ? WHERE staff_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "si", $passwordHash, $staffId);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

?>
