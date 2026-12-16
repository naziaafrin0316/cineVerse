
<?php

require_once __DIR__ . "/dbConnect.php";

function getAdminByEmail($email)
{
    global $conn;

    $sql = "SELECT * FROM admin WHERE admin_email = ? LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $admin;
}


function updateAdminPassword($adminId, $passwordHash)
{
    global $conn;

    $sql = "UPDATE admin SET password = ? WHERE admin_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "si", $passwordHash, $adminId);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

?>
