<?php

session_start();

if (
    isset($_SESSION["staff_id"]) &&
    ($_SESSION["user_role"] ?? "") === "staff"
) {
    header("Location: staff_dashboard.php");
    exit;
}

header("Location: ../login.html");
exit;

?>