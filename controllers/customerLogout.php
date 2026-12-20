<?php

session_start();

// Remove customer-specific session information.
unset($_SESSION["customer_id"]);
unset($_SESSION["customer_name"]);
unset($_SESSION["customer_email"]);

if (($_SESSION["user_role"] ?? "") === "customer") {
    unset($_SESSION["user_role"]);
}

// Keep the remembered email cookie.
// It will remain available until it expires or the customer
// chooses not to remember their email during login.

session_regenerate_id(true);

$_SESSION["customer_login_message"] = "You have logged out successfully.";

header("Location: ../views/customer/customer_login.php");
exit;

?>