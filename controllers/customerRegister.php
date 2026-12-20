<?php

session_start();

require_once __DIR__ . "/../models/customerModel.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/customer/customer_register.php");
    exit;
}

$name = trim($_POST["fullname"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$phone = trim($_POST["phone"] ?? "");
$gender = strtolower(trim($_POST["gender"] ?? ""));
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$errors = [];


// Validate Name
if (strlen($name) < 2 || strlen($name) > 100) {
    $errors["fullname"] =
        "Name must contain between 2 and 100 characters.";
}


// Validate Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
} else if (customerEmailExists($email)) {
    $errors["email"] =
        "This email address is already registered.";
}


// Validate Phone
if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] =
        "Enter a valid 11-digit Bangladesh phone number.";
}


// Validate Gender
if (!in_array($gender, ["male", "female"], true)) {
    $errors["gender"] = "Please select Male or Female.";
}


// Validate Password
if (strlen($password) < 8) {
    $errors["password"] =
        "Password must contain at least 8 characters.";
}


// Confirm Password
if ($confirmPassword === "") {
    $errors["confirm_password"] =
        "Please confirm your password.";
} else if ($password !== $confirmPassword) {
    $errors["confirm_password"] =
        "Passwords do not match.";
}


// Register Customer
if (empty($errors)) {

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if (
        registerCustomer(
            $name,
            $email,
            $phone,
            $gender,
            $passwordHash
        )
    ) {

        $_SESSION["customer_register_success"] =
            "Registration successful! Please log in.";

        header("Location: ../views/customer/customer_login.php");
        exit;

    } else {

        $errors["general"] =
            "Registration failed. Please try again.";

    }

}


// Preserve Form Data
$_SESSION["customer_register_errors"] = $errors;

$_SESSION["customer_register_values"] = [
    "fullname" => $name,
    "email" => $email,
    "phone" => $phone,
    "gender" => $gender
];

header("Location: ../views/customer/customer_register.php");
exit;

?>