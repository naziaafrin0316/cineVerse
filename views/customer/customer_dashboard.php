
<?php

session_start();

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../../views/login.html");
    exit;
}

$customerName = $_SESSION["customer_name"] ?? "Customer";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Dashboard - CineVerse</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .welcome-section {
            max-width: 900px;
            margin: 60px auto;
            padding: 40px 25px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .welcome-section h1 {
            color: #e50914;
        }

        .welcome-section p {
            font-size: 16px;
            line-height: 1.6;
        }

        .dashboard-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
        }

        .dashboard-links a {
            display: inline-block;
            padding: 12px 20px;
            background-color: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .dashboard-links a:hover {
            background-color: #b20710;
        }

        .account-management {
            margin-top: 28px;
            font-size: 14px;
        }

        .account-management a {
            color: #b20710;
            text-decoration: underline;
        }

        @media (max-width: 600px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .welcome-section {
                margin: 25px 15px;
            }

        }

    </style>

</head>

<body>

    <nav class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="customer_dashboard.php" class="active">
                Dashboard
            </a>

            <a href="new_movies.php">
                Now Showing
            </a>

            <a href="upcoming.php">
                Upcoming Movies
            </a>

            <a href="../../controllers/customerPaymentHistory.php">
                Payment History
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($customerName); ?>

            |

            <a href="../../controllers/customerLogout.php">
                Logout
            </a>

        </div>

    </nav>


    <main class="main-content">

        <section class="welcome-section">

            <h1>Welcome to CineVerse!</h1>

            <p>
                Hello,
                <strong>
                    <?php echo htmlspecialchars($customerName); ?>
                </strong>
                !
            </p>

            <p>
                You have successfully logged in to your customer account.
                Explore movies and get ready for your next cinema experience.
            </p>

            <div class="dashboard-links">

                <a href="new_movies.php">
                    Browse Now Showing Movies
                </a>

                <a href="upcoming.php">
                    Explore Upcoming Movies
                </a>

                <a href="../../controllers/customerPaymentHistory.php">
                    View Payment History
                </a>

            </div>

            <p class="account-management">
                <a href="delete_account.php">
                    Delete my account
                </a>
            </p>

        </section>

    </main>

</body>

</html>
