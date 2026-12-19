
<?php

session_start();

if (
    !isset($_SESSION["admin_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "admin"
) {
    header("Location: ../../views/login.html");
    exit;
}

$adminName = $_SESSION["admin_name"] ?? "Admin";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - CineVerse</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .admin-dashboard-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 35px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .admin-dashboard-container h1 {
            color: #e50914;
        }

        .admin-dashboard-container p {
            line-height: 1.6;
        }

        .admin-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
        }

        .admin-links a {
            display: inline-block;
            padding: 12px 20px;
            background: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .admin-links a:hover {
            background: #b20710;
        }

        .footer {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 25px;
            padding: 30px;
            background: #222;
            color: white;
        }

        @media (max-width: 700px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .admin-dashboard-container {
                margin: 25px 15px;
                padding: 20px;
            }

        }

    </style>

</head>

<body>

    <nav class="navbar">

        <div class="logo">
            CineVerse
        </div>

        <div class="nav-links">

            <a href="/cineVerse/cineVerse/views/Admin/admin_dashboard.php" class="active">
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
            <?php echo htmlspecialchars($adminName); ?>

            |

            <a href="../../controllers/logout.php">
                Logout
            </a>

        </div>

    </nav>


    <main class="main-content">

        <section class="admin-dashboard-container">

            <h1>Admin Dashboard</h1>

            <p>
                Welcome,
                <strong><?php echo htmlspecialchars($adminName); ?></strong>
            </p>

            <p>
                Manage staff, customers and payment records from your dashboard.
            </p>

            <div class="admin-links">

                <a href="/cineVerse/cineVerse/controllers/manageStaff.php">
                    Manage Staff
                </a>

                <a href="/cineVerse/cineVerse/controllers/manageCustomers.php">
                    Manage Customers
                </a>

                <a href="/cineVerse/cineVerse/controllers/adminPaymentHistory.php">
                    View All Payments
                </a>

            </div>

        </section>

    </main>


    <footer class="footer">

        <div class="footer-left">

            <h2>CineVerse</h2>

            <p>
                Level 8 of the Bashundhara City Shopping<br>
                Complex at 13/3 Ka, Panthapath, Tejgaon,<br>
                Dhaka 1205
            </p>

        </div>

        <div class="footer-right">

            <h2>Contact</h2>

            <p>cineverse@gmail.com</p>

            <p>017xxxxxxxx</p>

        </div>

    </footer>

</body>

</html>
