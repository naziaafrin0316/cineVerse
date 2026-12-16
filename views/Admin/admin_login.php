
<?php

session_start();

$error = $_SESSION["admin_login_error"] ?? "";
$email = $_SESSION["admin_login_email"] ?? $_COOKIE["remembered_admin_email"] ?? "";

unset($_SESSION["admin_login_error"]);
unset($_SESSION["admin_login_email"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - CineVerse</title>

    <link rel="stylesheet" href="../css/login.css">
</head>

<body>

    <main class="main-content">

        <form id="login-container"
              method="POST"
              action="../../controllers/adminLogin.php">

            <span class="login-badge">CineVerse</span>

            <h1 class="login-title">Admin Login</h1>

            <p class="login-description">Sign in to your Admin account</p>

            <?php if (!empty($error)) { ?>

                <p style="color: #e50914; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php } ?>

            <div class="form-group">

                <label for="email">Email:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($email); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password:</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    <input type="checkbox" name="remember_email" value="1">
                    Remember my email
                </label>

            </div>

            <input
                type="submit"
                class="submit-button"
                value="Login"
            >

            <p style="text-align: center;">
                <a href="../home.html">Back to Home</a>
            </p>

        </form>

    </main>

</body>

</html>
