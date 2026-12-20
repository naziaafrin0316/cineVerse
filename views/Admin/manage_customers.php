
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: admin_login.php");
    exit;
}

$customerList = $customerList ?? [];
$searchTerm = $searchTerm ?? "";
$error = $error ?? "";
$success = $success ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Customers - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

    <script src="/cineVerse/cineVerse/views/Admin/js/customer-search.js" defer></script>

</head>

<body>

    <div class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="/cineVerse/cineVerse/views/Admin/admin_dashboard.php">
                Dashboard
            </a>

            <a href="/cineVerse/cineVerse/views/Admin/add_staff.php">
                Add Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/updateStaff.php">
                Update Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageStaff.php">
                Manage Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/deleteStaff.php">
                Delete Staff
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageCustomers.php" class="active">
                Manage Customers
            </a>

            <a href="/cineVerse/cineVerse/controllers/adminPaymentHistory.php">
                All Payments
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>

            ||

            <a href="/cineVerse/cineVerse/controllers/logout.php">
                Logout
            </a>

        </div>

    </div>


    <div class="main-content">

        <div class="table-container">

            <h1>Manage Customers</h1>


            <?php if ($error != "") { ?>

                <p style="color: #e50914; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php } ?>


            <?php if ($success != "") { ?>

                <p style="color: green; text-align: center;">
                    <?php echo htmlspecialchars($success); ?>
                </p>

            <?php } ?>


            <!-- AJAX Search -->

            <form
                id="customerSearchForm"
                method="GET"
                action="/cineVerse/cineVerse/controllers/manageCustomers.php"
            >

                <input
                    type="text"
                    id="customerSearchInput"
                    name="search"
                    placeholder="Search by name, email or phone"
                    value="<?php echo htmlspecialchars($searchTerm); ?>"
                    style="width: 300px; padding: 10px; border: 1px solid #cccccc; border-radius: 5px;"
                >

                <button type="submit">
                    Search
                </button>

                <a
                    href="/cineVerse/cineVerse/controllers/manageCustomers.php"
                    class="button"
                >
                    Show All
                </a>

            </form>

            <p
                id="customerSearchMessage"
                style="color: #666; font-size: 13px;"
            ></p>

            <br>


            <!-- Customer Table -->

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody id="customerTableBody">

                    <?php if (count($customerList) > 0) { ?>

                        <?php foreach ($customerList as $customer) { ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($customer["customer_id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer["customer_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer["customer_email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer["customer_phone"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer["gender"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer["status"]); ?>
                                </td>

                                <td>

                                    <form
                                        method="POST"
                                        action="/cineVerse/cineVerse/controllers/manageCustomers.php"
                                    >

                                        <input
                                            type="hidden"
                                            name="customer_id"
                                            value="<?php echo htmlspecialchars($customer["customer_id"]); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="search"
                                            value="<?php echo htmlspecialchars($searchTerm); ?>"
                                        >

                                        <?php if ($customer["status"] == "active") { ?>

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="inactive"
                                            >

                                            <button type="submit">
                                                Deactivate
                                            </button>

                                        <?php } else { ?>

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="active"
                                            >

                                            <button type="submit">
                                                Activate
                                            </button>

                                        <?php } ?>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="7" style="text-align: center;">
                                No customers found.
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <div class="footer">

        <div class="footer-left">

            <h1>CineVerse</h1>

            <p>
                Level 8 of the Bashundhara City Shopping<br>
                Complex at 13/3 Ka, Panthapath, Tejgaon,<br>
                Dhaka 1205
            </p>

        </div>

        <div class="footer-right">

            <h1>Contact</h1>

            <p>cineverse@gmail.com</p>
            <p>017xxxxxxxx</p>

        </div>

    </div>

</body>

</html>
