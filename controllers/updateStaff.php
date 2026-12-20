
<?php

session_start();

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: ../views/Admin/admin_login.php");
    exit;
}

require_once __DIR__ . "/../models/staffModel.php";


// Handle Update Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $staffId = (int) ($_POST["staff_id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");

    $error = "";


    if ($staffId <= 0 || !getStaffById($staffId)) {
        $error = "Please select a valid staff member.";
    }
    else if (strlen($name) < 2 || strlen($name) > 100) {
        $error = "Name must contain between 2 and 100 characters.";
    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    }
    else if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $error = "Enter a valid 11-digit Bangladesh phone number.";
    }
    else if (staffEmailExistsForOtherStaff($email, $staffId)) {
        $error = "This email is already used by another staff member.";
    }


    if ($error == "") {

        if (updateStaff($staffId, $name, $email, $phone)) {

            $_SESSION["update_staff_success"] =
                "Staff information updated successfully!";

        }
        else {

            $error = "Unable to update staff information.";

        }

    }


    if ($error != "") {

        $_SESSION["update_staff_error"] = $error;

        $_SESSION["update_staff_values"] = [
            "name" => $name,
            "email" => $email,
            "phone" => $phone
        ];

    }

    header("Location: updateStaff.php?staff_id=" . $staffId);
    exit;

}


// Load Staff List
$staffList = getStaffList();


// Load Selected Staff Member
$selectedStaffId = (int) ($_GET["staff_id"] ?? 0);

$selectedStaff = null;

if ($selectedStaffId > 0) {
    $selectedStaff = getStaffById($selectedStaffId);
}


// Retrieve Messages
$error = $_SESSION["update_staff_error"] ?? "";
$success = $_SESSION["update_staff_success"] ?? "";
$values = $_SESSION["update_staff_values"] ?? [];

unset($_SESSION["update_staff_error"]);
unset($_SESSION["update_staff_success"]);
unset($_SESSION["update_staff_values"]);


// Display View
require_once __DIR__ . "/../views/Admin/update_staff.php";

?>
