<?php

$errors = array(
    "email" => "",
    "password" => "",
    "role" => ""
);

$successMessage = "";

$email = "";
$password = "";
$role = "";


// Form Submit Event
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Values
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $role = isset($_POST["role"]) ? trim($_POST["role"]) : "";

    $trimmedPassword = trim($password);


    // 1. Email Validation
    if (empty($email)) {

        $errors["email"] = "Email cannot be empty.";

    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors["email"] = "Enter a valid email address.";

    }


    // 2. Password Validation
    if (empty($trimmedPassword)) {

        $errors["password"] = "Password cannot be empty.";

    }
    else if (strlen($trimmedPassword) < 6) {

        $errors["password"] = "Password must contain at least 6 characters.";

    }


    // 3. User Category Validation
    if (empty($role)) {

        $errors["role"] = "Please select a user category.";

    }
    else if (!in_array($role, array("admin", "customer", "staff"))) {

        $errors["role"] = "Invalid user category.";

    }


    // Display Success Message
    if (
        empty($errors["email"]) &&
        empty($errors["password"]) &&
        empty($errors["role"])
    ) {

        $successMessage = "All login fields are valid!";

    }

}

?>