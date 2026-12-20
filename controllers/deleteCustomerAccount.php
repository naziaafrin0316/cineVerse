
<?php

session_start();

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../views/login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/customer/customer_dashboard.php");
    exit;
}

require_once __DIR__ . "/../models/customerModel.php";

// Verify the CSRF token.
$submittedToken = $_POST["csrf_token"] ?? "";
$sessionToken = $_SESSION["delete_account_csrf"] ?? "";

if (
    !is_string($submittedToken) ||
    $submittedToken === "" ||
    $sessionToken === "" ||
    !hash_equals($sessionToken, $submittedToken)
) {
    $_SESSION["delete_account_error"] =
        "Your request has expired. Please try again.";

    header("Location: ../views/customer/delete_account.php");
    exit;
}

// Check the confirmation checkbox.
if (($_POST["confirm_delete"] ?? "") !== "yes") {
    $_SESSION["delete_account_error"] =
        "Please confirm that you understand the account deletion notice.";

    header("Location: ../views/customer/delete_account.php");
    exit;
}

// Get the current password.
$password = $_POST["password"] ?? "";

if (!is_string($password) || $password === "") {
    $_SESSION["delete_account_error"] =
        "Enter your current password to continue.";

    header("Location: ../views/customer/delete_account.php");
    exit;
}

$customerId = (int) $_SESSION["customer_id"];

// Delete the account after verifying the password.
if (!deleteCustomerAccount($customerId, $password)) {
    $_SESSION["delete_account_error"] =
        "Account deletion failed. Check your password and try again.";

    header("Location: ../views/customer/delete_account.php");
    exit;
}

// Clear the current session.
$_SESSION = [];

// Remove the session cookie.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        [
            "expires" => time() - 42000,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => $params["samesite"] ?? "Lax"
        ]
    );
}

// Remove the remembered email cookie.
setcookie("remembered_customer_email", "", [
    "expires" => time() - 3600,
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);

setcookie("remembered_customer_email", "", [
    "expires" => time() - 3600,
    "path" => "/cineVerse/cineVerse/",
    "httponly" => true,
    "samesite" => "Lax"
]);

session_destroy();

// Return the customer to the login page.
header("Location: ../views/login.html?account_deleted=1");
exit;

?>
