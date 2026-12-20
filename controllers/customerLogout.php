
<?php

session_start();

// Remove customer-specific session information.
unset(
    $_SESSION["customer_id"],
    $_SESSION["customer_name"],
    $_SESSION["customer_email"]
);

if (($_SESSION["user_role"] ?? "") === "customer") {
    unset($_SESSION["user_role"]);
}

// Keep the remembered email cookie.
session_regenerate_id(true);

// Redirect to the shared Login page.
header("Location: ../views/login.html?logged_out=1");
exit;

?>
