<?php

session_start();

if (
    isset($_SESSION["customer_id"]) &&
    ($_SESSION["user_role"] ?? "") === "customer"
) {
    header("Location: customer_dashboard.php");
    exit;
}

header("Location: ../login.html");
exit;

?>