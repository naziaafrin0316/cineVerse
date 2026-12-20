
<?php

session_start();

require_once __DIR__ . "/../models/staffAuthModel.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/staff/staff_login.php");
    exit;
}

$email = strtolower(trim($_POST["email"] ?? ""));
$password = $_POST["password"] ?? "";
$rememberEmail = isset($_POST["remember_email"]);

$error = "";


// Email Validation
if ($email === "") {
    $error = "Email cannot be empty.";
}
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Enter a valid email address.";
}


// Password Validation
else if ($password === "") {
    $error = "Password cannot be empty.";
}


// Check Staff Account
if ($error === "") {

    $staff = getStaffByEmailForLogin($email);

    if (!$staff || strtolower($staff["status"]) !== "active") {

        $error = "Invalid email or password.";

    }
    else {

        $storedPassword = $staff["password"];

        // Verify a securely hashed password
        $passwordCorrect = password_verify($password, $storedPassword);

        // Support existing plain-text demo passwords
        if (!$passwordCorrect && hash_equals($storedPassword, $password)) {

            $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);

            if (updateStaffLoginPassword($staff["staff_id"], $newPasswordHash)) {
                $passwordCorrect = true;
            }

        }

        if ($passwordCorrect) {

            session_regenerate_id(true);

            $_SESSION["staff_id"] = $staff["staff_id"];
            $_SESSION["staff_name"] = $staff["staff_name"];
            $_SESSION["staff_email"] = $staff["staff_email"];
            $_SESSION["user_role"] = "staff";


            // Remember Staff Email
            if ($rememberEmail) {

                setcookie("remembered_staff_email", $email, [
                    "expires" => time() + (86400 * 30),
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

            }
            else {

                setcookie("remembered_staff_email", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

            }

            header("Location: ../views/staff/staff_dashboard.php");
            exit;

        }
        else {

            $error = "Invalid email or password.";

        }

    }

}


// Return Error to Login Page
$_SESSION["staff_login_error"] = $error;
$_SESSION["staff_login_email"] = $email;

header("Location: ../views/staff/staff_login.php");
exit;

?>
