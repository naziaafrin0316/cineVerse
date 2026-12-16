
<?php

session_start();

require_once __DIR__ . "/../models/staffModel.php";

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: ../views/Admin/admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../views/Admin/add_staff.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$phone = trim($_POST["phone"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$password = $_POST["password"] ?? "";

$error = "";


// Name validation
if ($name == "") {
    $error = "Name cannot be empty.";
}
else if (strlen($name) > 100) {
    $error = "Name is too long.";
}


// Email validation
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Enter a valid email address.";
}


// Phone validation
else if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $error = "Enter a valid 11-digit Bangladesh phone number.";
}


// Gender validation
else if (!in_array($gender, ["male", "female"], true)) {
    $error = "Please select a valid gender.";
}


// Password validation
else if (strlen($password) < 6) {
    $error = "Temporary password must contain at least 6 characters.";
}


// Database insertion
if ($error == "") {

    if (staffEmailExists($email)) {

        $error = "This email is already registered.";

    }
    else {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $adminId = (int) $_SESSION["admin_id"];

        if (addStaff($name, $email, $phone, $gender, $passwordHash, $adminId)) {

            $_SESSION["add_staff_success"] = "Staff member added successfully!";

            header("Location: ../views/Admin/add_staff.php");
            exit;

        }
        else {

            $error = "Unable to add staff. Please try again.";

        }

    }

}


$_SESSION["add_staff_error"] = $error;

$_SESSION["add_staff_values"] = [
    "name" => $name,
    "email" => $email,
    "phone" => $phone,
    "gender" => $gender
];

header("Location: ../views/Admin/add_staff.php");
exit;

?>
