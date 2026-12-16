<?php

session_start();

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] != "admin") {

    header("Location: admin_login.php");
    exit;
}

$adminName = htmlspecialchars($_SESSION["admin_name"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - CineVerse</title>

    <link rel="stylesheet" href="../css/style.css">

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
        </div>


    </div>

    <div class="user">

        Welcome, <?php echo $adminName; ?> ||

        <a href="../../controllers/logout.php">Logout</a>

    </div>

    </div>

    <div class="main-content">

        <div class="dashboard-container">

            <h1>Admin Dashboard</h1>

            <p>Welcome, <?php echo $adminName; ?></p>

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