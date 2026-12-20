
<?php

session_start();

require_once __DIR__ . "/../models/adminModel.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../views/Admin/admin_login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

$rememberEmail = isset($_POST["remember_email"]);

$error = "";


// Email validation
if (empty($email)) {
    $error = "Email cannot be empty.";
}
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Enter a valid email address.";
}


// Password validation
if (empty($password) && empty($error)) {
    $error = "Password cannot be empty.";
}


// Check database
if (empty($error)) {

    $admin = getAdminByEmail($email);

    if (!$admin || strtolower($admin["status"]) != "active") {

        $error = "Invalid email or password.";

    }
    else {

        $storedPassword = $admin["password"];

        // Check hashed password first
        $passwordCorrect = password_verify($password, $storedPassword);

        // Support existing plain-text passwords
        if (!$passwordCorrect && hash_equals($storedPassword, $password)) {

            $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);

            if (updateAdminPassword($admin["admin_id"], $newPasswordHash)) {
                $passwordCorrect = true;
            }
        }

        if ($passwordCorrect) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["admin_id"];
            $_SESSION["admin_name"] = $admin["admin_name"];
            $_SESSION["admin_email"] = $admin["admin_email"];
            $_SESSION["user_role"] = "admin";

            // Remember email using a cookie
            if ($rememberEmail) {

                setcookie("remembered_admin_email", $email, [
                    "expires" => time() + (86400 * 30),
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

            }
            else {

                setcookie("remembered_admin_email", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

            }

            header("Location: ../views/Admin/admin_dashboard.php");
            exit;

        }
        else {

            $error = "Invalid email or password.";

        }

    }

}


// Return error to login page
$_SESSION["admin_login_error"] = $error;
$_SESSION["admin_login_email"] = $email;

header("Location: ../views/Admin/admin_login.php");
exit;

?>
