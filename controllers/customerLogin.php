<?php

session_start();

require_once __DIR__ . "/../models/customerModel.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/customer/customer_login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$rememberEmail = isset($_POST["remember_email"]);

$error = "";

if ($email === "") {
    $error = "Email cannot be empty.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Enter a valid email address.";
}

if ($password === "" && $error === "") {
    $error = "Password cannot be empty.";
}

if ($error === "") {

    $customer = getCustomerByEmail($email);

    if (
        !$customer ||
        strtolower(trim((string)($customer["status"] ?? ""))) !== "active"
    ) {
        $error = "Invalid email or password.";
    } else {

        $storedPassword = (string)$customer["password"];

        // Check hashed password first.
        $passwordCorrect = password_verify($password, $storedPassword);

        // Support existing plain-text passwords.
        if (
            !$passwordCorrect &&
            $storedPassword !== "" &&
            hash_equals($storedPassword, $password)
        ) {
            $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);

            if (updateCustomerPassword(
                $customer["customer_id"],
                $newPasswordHash
            )) {
                $passwordCorrect = true;
            }
        }

        if ($passwordCorrect) {

            session_regenerate_id(true);

            $_SESSION["customer_id"] = $customer["customer_id"];
            $_SESSION["customer_name"] = $customer["customer_name"];
            $_SESSION["customer_email"] = $customer["customer_email"];
            $_SESSION["user_role"] = "customer";

            // Remember the customer's email for 30 days.
            if ($rememberEmail) {

                setcookie("remembered_customer_email", $email, [
                    "expires" => time() + (86400 * 30),
                    "path" => "/cineVerse/cineVerse/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

            } else {

                setcookie("remembered_customer_email", "", [
                    "expires" => time() - 3600,
                    "path" => "/cineVerse/cineVerse/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

            }

            header("Location: ../views/customer/customer_dashboard.php");
            exit;

        } else {

            $error = "Invalid email or password.";
        }
    }
}

// Keep the email when returning to the login page.
$_SESSION["customer_login_error"] = $error;
$_SESSION["customer_login_email"] = $email;

header("Location: ../views/customer/customer_login.php");
exit;

?>