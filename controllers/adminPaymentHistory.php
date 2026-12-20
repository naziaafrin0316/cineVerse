
<?php

session_start();

if (
    !isset($_SESSION["admin_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "admin"
) {
    header("Location: ../views/login.html");
    exit;
}

require_once __DIR__ . "/../models/adminPaymentHistoryModel.php";

$paymentHistory = getAllPaymentHistory();

require_once __DIR__ . "/../views/Admin/payment_history.php";

?>
