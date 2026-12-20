
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: /cineVerse/cineVerse/views/login.html");
    exit;
}

$staffList = $staffList ?? [];
$error = $error ?? "";
$success = $success ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Staff - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

</head>

<body>

    <div class="navbar">

        <div class="logo">
            CineVerse
        </div>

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

            <a href="/cineVerse/cineVerse/controllers/manageCustomers.php">
                Manage Customers
            </a>

            <a href="/cineVerse/cineVerse/controllers/adminPaymentHistory.php">
                All Payments
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($_SESSION["admin_name"]); ?> ||

            <a href="/cineVerse/cineVerse/controllers/logout.php">
                Logout
            </a>

        </div>

    </div>


    <div class="main-content">

        <div class="table-container">

            <h1>Delete Staff</h1>


            <?php if (!empty($error)) { ?>

                <p style="color: #e50914; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php } ?>


            <?php if (!empty($success)) { ?>

                <p style="color: green; text-align: center;">
                    <?php echo htmlspecialchars($success); ?>
                </p>

            <?php } ?>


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

                <tbody>

                    <?php if (count($staffList) > 0) { ?>

                        <?php foreach ($staffList as $staff) { ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($staff["staff_id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($staff["staff_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($staff["staff_email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($staff["staff_phone"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($staff["gender"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($staff["status"]); ?>
                                </td>

                                <td>

                                    <form
                                        method="POST"
                                        action="/cineVerse/cineVerse/controllers/deleteStaff.php"
                                        onsubmit="return confirm('Are you sure you want to delete this staff member?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="staff_id"
                                            value="<?php echo (int)$staff["staff_id"]; ?>"
                                        >

                                        <button type="submit">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="7" style="text-align: center;">
                                No staff members found.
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
