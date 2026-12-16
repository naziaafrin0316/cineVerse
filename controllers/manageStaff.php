
<?php

session_start();

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {

    header("Location: ../views/Admin/admin_login.php");
    exit;

}

require_once __DIR__ . "/../models/staffModel.php";

$searchTerm = trim($_GET["search"] ?? "");

$staffList = getStaffList($searchTerm);

require_once __DIR__ . "/../views/Admin/manage_staff.php";

?>
