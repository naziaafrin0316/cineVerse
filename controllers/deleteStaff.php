
<?php

session_start();

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: ../views/Admin/admin_login.php");
    exit;
}

require_once __DIR__ . "/../models/staffModel.php";


// Delete Staff
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staffId = (int) ($_POST["staff_id"] ?? 0);

    if ($staffId <= 0) {

        $_SESSION["delete_staff_error"] = "Invalid staff selection.";

    }
    else if (!getStaffById($staffId)) {

        $_SESSION["delete_staff_error"] = "Staff member not found.";

    }
    else {

        if (deleteStaff($staffId)) {

            $_SESSION["delete_staff_success"] =
                "Staff member deleted successfully!";

        }
        else {

            $_SESSION["delete_staff_error"] =
                "Unable to delete staff member.";

        }

    }

    header("Location: deleteStaff.php");
    exit;

}


// Display Staff
$staffList = getStaffList();

$error = $_SESSION["delete_staff_error"] ?? "";
$success = $_SESSION["delete_staff_success"] ?? "";

unset($_SESSION["delete_staff_error"]);
unset($_SESSION["delete_staff_success"]);


// Display View
require_once __DIR__ . "/../views/Admin/delete_staff.php";

?>
