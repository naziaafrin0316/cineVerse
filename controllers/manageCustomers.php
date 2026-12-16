
<?php

session_start();

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {

    header("Location: ../views/Admin/admin_login.php");
    exit;

}

require_once __DIR__ . "/../models/adminCustomerModel.php";


// Handle Customer Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customerId = (int) ($_POST["customer_id"] ?? 0);
    $status = trim($_POST["status"] ?? "");
    $searchTerm = trim($_POST["search"] ?? "");

    if ($customerId <= 0) {

        $_SESSION["customer_error"] = "Invalid customer selection.";

    }
    else if (!in_array($status, ["active", "inactive"], true)) {

        $_SESSION["customer_error"] = "Invalid customer status.";

    }
    else {

        if (updateCustomerStatus($customerId, $status)) {

            $_SESSION["customer_success"] =
                "Customer status updated successfully!";

        }
        else {

            $_SESSION["customer_error"] =
                "Unable to update customer status.";

        }

    }

    header("Location: manageCustomers.php?search=" . urlencode($searchTerm));
    exit;

}


// Search Customers
$searchTerm = trim($_GET["search"] ?? "");

$customerList = getAdminCustomerList($searchTerm);


// Retrieve Messages
$error = $_SESSION["customer_error"] ?? "";
$success = $_SESSION["customer_success"] ?? "";

unset($_SESSION["customer_error"]);
unset($_SESSION["customer_success"]);


// Load View
require_once __DIR__ . "/../views/Admin/manage_customers.php";

?>
