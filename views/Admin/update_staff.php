<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: admin_login.php");
    exit;
}

$staffList = $staffList ?? [];
$selectedStaffId = $selectedStaffId ?? 0;
$selectedStaff = $selectedStaff ?? null;
$error = $error ?? "";
$success = $success ?? "";
$values = $values ?? [];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Staff - CineVerse</title>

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

            <a href="/cineVerse/cineVerse/views/Admin/update_staff.php">
                Update Staff
            </a>

            <a href="/cineVerse/cineVerse/views/Admin/manage_staff.php">
                Manage Staff
            </a>

            <a href="/cineVerse/cineVerse/views/Admin/delete_staff.php">
                Delete Staff
            </a>

            <a href="/cineVerse/cineVerse/views/Admin/manage_customers.php">
                Manage Customers
            </a>

            <a href="/cineVerse/cineVerse/controllers/adminPaymentHistory.php">
                All Payments
            </a>

        </div>

        <div class="user">

            Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?> ||

            <a href="../../controllers/logout.php">
                Logout
            </a>

        </div>

    </div>


    <div class="main-content">

        <div class="form-container">

            <h1>Update Staff</h1>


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


            <!-- Select Staff -->

            <form method="GET" action="updateStaff.php">

                <label for="staff_id">Select Staff</label>

                <select
                    id="staff_id"
                    name="staff_id"
                    onchange="this.form.submit()"
                    required>

                    <option value="">Select Staff</option>

                    <?php foreach ($staffList as $staff) { ?>

                        <option
                            value="<?php echo $staff["staff_id"]; ?>"
                            <?php echo ($selectedStaffId == $staff["staff_id"]) ? "selected" : ""; ?>>

                            <?php
                            echo htmlspecialchars(
                                $staff["staff_name"] . " - " . $staff["staff_email"]
                            );
                            ?>

                        </option>

                    <?php } ?>

                </select>

                <noscript>
                    <input type="submit" value="Load Staff">
                </noscript>

            </form>


            <?php if ($selectedStaff) { ?>

                <?php

                $staffName = $values["name"] ?? $selectedStaff["staff_name"];
                $staffEmail = $values["email"] ?? $selectedStaff["staff_email"];
                $staffPhone = $values["phone"] ?? $selectedStaff["staff_phone"];

                ?>


                <!-- Update Staff Form -->

                <form method="POST" action="updateStaff.php">

                    <input
                        type="hidden"
                        name="staff_id"
                        value="<?php echo $selectedStaff["staff_id"]; ?>">


                    <label for="name">Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php echo htmlspecialchars($staffName); ?>"
                        required>


                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($staffEmail); ?>"
                        required>


                    <label for="phone">Phone</label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="<?php echo htmlspecialchars($staffPhone); ?>"
                        placeholder="01XXXXXXXXX"
                        required>


                    <input type="submit" value="Update Staff">

                </form>


            <?php } ?>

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