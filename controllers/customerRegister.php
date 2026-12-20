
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

$error = "";


// Validate Name
if (strlen($name) < 2 || strlen($name) > 100) {
    $error = "Name must contain between 2 and 100 characters.";
}

// Validate Email
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Enter a valid email address.";
}

// Validate Phone
else if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $error = "Enter a valid 11-digit Bangladesh phone number.";
}

// Validate Gender
else if (!in_array($gender, ["male", "female"], true)) {
    $error = "Please select Male or Female.";
}

// Validate Password
else if (strlen($password) < 8) {
    $error = "Password must contain at least 8 characters.";
}

// Confirm Password
else if ($password !== $confirmPassword) {
    $error = "Passwords do not match.";
}

// Check Duplicate Email
else if (customerEmailExists($email)) {
    $error = "This email address is already registered.";
}


// Register Customer
if ($error === "") {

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

    }
    else {
        $error = "Registration failed. Please try again.";
    }

}


// Preserve Form Data
$_SESSION["customer_register_error"] = $error;

$_SESSION["customer_register_values"] = [
    "fullname" => $name,
    "email" => $email,
    "phone" => $phone,
    "gender" => $gender
];

header("Location: ../views/customer/customer_register.php");
exit;

?>
