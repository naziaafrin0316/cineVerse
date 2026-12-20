<?php

session_start();

if (
    isset($_SESSION["admin_id"]) &&
    ($_SESSION["user_role"] ?? "") === "admin"
) {
    header("Location: admin_dashboard.php");
    exit;
}

header("Location: ../login.html");
exit;

?>