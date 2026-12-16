
<?php
include "../CONTROL/login_control.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - CineVerse</title>

    <!-- External CSS -->
      <link rel="stylesheet" href="../CSS/login.css">
</head>

<body>

    <main class="main-content">

        <form id="login-container"  action=" " method="POST">
>

            <span class="login-badge">CineVerse</span>

            <h1 class="login-title">Login</h1>

            <p class="login-description">Sign in to your account</p>


            <!-- Email -->
            <div class="form-group">

                <label for="email">Email:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($email); ?>"
                >

                <p style="color: #e50914; font-size: 12px;">
                    <?php echo htmlspecialchars($errors["email"]); ?>
                </p>

            </div>


            <!-- Password -->
            <div class="form-group">

                <label for="password">Password:</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                >

                <p style="color: #e50914; font-size: 12px;">
                    <?php echo htmlspecialchars($errors["password"]); ?>
                </p>

            </div>


            <!-- User Category -->
            <div class="form-group">

                <label for="role">Login As:</label>

                <select id="role" name="role">

                    <option value="" <?php echo ($role == "") ? "selected" : ""; ?>>
                        Select User Category
                    </option>

                    <option value="admin" <?php echo ($role == "admin") ? "selected" : ""; ?>>
                        Admin
                    </option>

                    <option value="customer" <?php echo ($role == "customer") ? "selected" : ""; ?>>
                        Customer
                    </option>

                    <option value="staff" <?php echo ($role == "staff") ? "selected" : ""; ?>>
                        Staff
                    </option>

                </select>

                <p style="color: #e50914; font-size: 12px;">
                    <?php echo htmlspecialchars($errors["role"]); ?>
                </p>

            </div>


            <!-- Success Message -->
            <?php if ($successMessage != "") { ?>

                <p style="color: green; text-align: center;">
                    <?php echo htmlspecialchars($successMessage); ?>
                </p>

            <?php } ?>


            <input
                type="submit"
                class="submit-button"
                value="Login"
            >


            <a href="../home.html">
                Don't have an account? Register here
            </a>

        </form>

    </main>

</body>

</html>