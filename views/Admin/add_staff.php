
<?php

session_start();

if (!isset($_SESSION["admin_id"]) || $_SESSION["user_role"] !== "admin") {
    header("Location: admin_login.php");
    exit;
}

$error = $_SESSION["add_staff_error"] ?? "";
$success = $_SESSION["add_staff_success"] ?? "";
$values = $_SESSION["add_staff_values"] ?? [];

unset($_SESSION["add_staff_error"]);
unset($_SESSION["add_staff_success"]);
unset($_SESSION["add_staff_values"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Staff - CineVerse</title>

    <link rel="stylesheet" href="../css/style.css">

    <script src="js/add-staff-validation.js" defer></script>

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

            <a href="/cineVerse/cineVerse/views/Admin/admin_payment_history.php">
                All Payments
            </a>

        </div>

        <div class="user">

            <?php echo htmlspecialchars($_SESSION["admin_name"]); ?> ||

            <a href="../../controllers/logout.php">Logout</a>

        </div>

    </div>


    <div class="main-content">

        <div class="form-container">

            <h1>Add Staff</h1>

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


            <form id="staffForm"
                method="POST"
                action="../../controllers/addStaff.php">

                <label for="name">Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?php echo htmlspecialchars($values["name"] ?? ""); ?>"
                    required>


                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($values["email"] ?? ""); ?>"
                    required>


                <label for="phone">Phone</label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?php echo htmlspecialchars($values["phone"] ?? ""); ?>"
                    placeholder="01XXXXXXXXX"
                    required>


                <label>Gender</label>

                <div class="gender-options">

                    <input
                        type="radio"
                        id="male"
                        name="gender"
                        value="male"
                        <?php echo (($values["gender"] ?? "") == "male") ? "checked" : ""; ?>
                        required>

                    <label for="male">Male</label>

                    <input
                        type="radio"
                        id="female"
                        name="gender"
                        value="female"
                        <?php echo (($values["gender"] ?? "") == "female") ? "checked" : ""; ?>>

                    <label for="female">Female</label>

                </div>


                <label for="password">Temporary Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="6"
                    required>


                <input type="submit" value="Add Staff">

            </form>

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
