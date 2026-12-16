
<?php

require_once __DIR__ . "/dbConnect.php";


// Check whether an email already exists
function staffEmailExists($email)
{
    global $conn;

    $sql = "SELECT staff_id FROM staff WHERE staff_email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return true;
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $exists = mysqli_num_rows($result) > 0;

    mysqli_stmt_close($stmt);

    return $exists;
}


// Add Staff
function addStaff($name, $email, $phone, $gender, $password, $adminId)
{
    global $conn;

    $sql = "INSERT INTO staff
            (staff_name, staff_email, staff_phone, gender,
             password, admin_id, status)
            VALUES (?, ?, ?, ?, ?, ?, 'active')";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $name,
        $email,
        $phone,
        $gender,
        $password,
        $adminId
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}


// Display and Search Staff
function getStaffList($searchTerm = "")
{
    global $conn;

    $sql = "SELECT staff_id, staff_name, staff_email,
                   staff_phone, gender, status
            FROM staff
            WHERE staff_name LIKE ? OR staff_email LIKE ?
            ORDER BY staff_id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    $search = "%" . $searchTerm . "%";

    mysqli_stmt_bind_param($stmt, "ss", $search, $search);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $staffList = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $staffList[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $staffList;
}


// Get One Staff Member
function getStaffById($staffId)
{
    global $conn;

    $sql = "SELECT staff_id, staff_name, staff_email,
                   staff_phone, gender, status
            FROM staff
            WHERE staff_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $staffId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $staff = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $staff;
}


// Check Email for Another Staff Member
function staffEmailExistsForOtherStaff($email, $staffId)
{
    global $conn;

    $sql = "SELECT staff_id
            FROM staff
            WHERE staff_email = ? AND staff_id != ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return true;
    }

    mysqli_stmt_bind_param($stmt, "si", $email, $staffId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $exists = mysqli_num_rows($result) > 0;

    mysqli_stmt_close($stmt);

    return $exists;
}


// Update Staff Information
function updateStaff($staffId, $name, $email, $phone)
{
    global $conn;

    $sql = "UPDATE staff
            SET staff_name = ?,
                staff_email = ?,
                staff_phone = ?
            WHERE staff_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $name,
        $email,
        $phone,
        $staffId
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}


// Delete Staff
function deleteStaff($staffId)
{
    global $conn;

    $sql = "DELETE FROM staff WHERE staff_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $staffId);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

?>
