
<?php

session_start();

if (
    !isset($_SESSION["customer_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "customer"
) {
    header("Location: ../../views/login.html");
    exit;
}

// Generate a CSRF token.
if (empty($_SESSION["delete_account_csrf"])) {
    $_SESSION["delete_account_csrf"] = bin2hex(random_bytes(32));
}

$error = $_SESSION["delete_account_error"] ?? "";

unset($_SESSION["delete_account_error"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Account - CineVerse</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .delete-account-container {
            max-width: 650px;
            margin: 45px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .delete-account-container h1 {
            color: #e50914;
            text-align: center;
        }

        .warning {
            padding: 15px;
            margin: 20px 0;
            background: #fff2f2;
            border-left: 4px solid #e50914;
            line-height: 1.6;
        }

        .error-message {
            padding: 12px;
            margin-bottom: 18px;
            color: #b20710;
            background: #ffe8e8;
            border-radius: 5px;
            text-align: center;
        }

        .delete-account-container label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
        }

        .delete-account-container input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .confirmation {
            display: flex !important;
            align-items: flex-start;
            gap: 10px;
            font-weight: normal !important;
            line-height: 1.5;
        }

        .confirmation input {
            margin-top: 4px;
        }

        .delete-button {
            width: 100%;
            margin-top: 15px;
            padding: 12px;
            border: none;
            border-radius: 5px;
            color: white;
            background: #b20710;
            cursor: pointer;
            font-size: 15px;
        }

        .delete-button:hover {
            background: #8f050c;
        }

        .back-link {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #333;
        }

    </style>

</head>

<body>

    <nav class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="customer_dashboard.php">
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
            <?php echo htmlspecialchars($_SESSION["customer_name"] ?? "Customer"); ?>

            |

            <a href="../../controllers/customerLogout.php">
                Logout
            </a>

        </div>

    </nav>

    <main class="main-content">

        <section class="delete-account-container">

            <h1>Delete My Account</h1>

            <div class="warning">

                <strong>Please read before continuing.</strong>

                <ul>

                    <li>
                        Your Customer account and personal profile details will be permanently deleted.
                    </li>

                    <li>
                        Your existing bookings, seat records, and payment history will be kept for cinema records.
                    </li>

                    <li>
                        Historical transactions will no longer be linked to your account and will appear as "Deleted Customer" in Admin records.
                    </li>

                    <li>
                        You will lose access to your account and its booking/payment history after deletion.
                    </li>

                </ul>

            </div>


            <?php if ($error !== "") { ?>

                <div class="error-message">

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <form
                method="POST"
                action="../../controllers/deleteCustomerAccount.php"
                onsubmit="return confirm('Are you sure you want to permanently delete your CineVerse account? This cannot be undone.');"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION["delete_account_csrf"]); ?>"
                >


                <label for="password">
                    Enter your current password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >


                <label class="confirmation">

                    <input
                        type="checkbox"
                        name="confirm_delete"
                        value="yes"
                        required
                    >

                    I understand that my account will be permanently deleted and I will lose access to my account history.

                </label>


                <button type="submit" class="delete-button">
                    Permanently Delete My Account
                </button>

            </form>


            <a href="customer_dashboard.php" class="back-link">
                Cancel and return to Dashboard
            </a>

        </section>

    </main>

</body>

</html>
