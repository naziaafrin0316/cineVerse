
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION["customer_register_error"] ?? "";
$values = $_SESSION["customer_register_values"] ?? [];

if (!is_array($values)) {
    $values = [];
}

unset($_SESSION["customer_register_error"]);
unset($_SESSION["customer_register_values"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Registration - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

</head>

<body>

    <div class="main-content">

        <div class="form-container">

            <h1>Customer Registration</h1>

            <p style="text-align: center;">
                Create your CineVerse account to book movie tickets.
            </p>

            <?php if ($error !== "") { ?>

                <p style="color: #e50914; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php } ?>

            <form
                method="POST"
                action="/cineVerse/cineVerse/controllers/customerRegister.php"
            >

                <label for="fullname">Full Name:</label>

                <input
                    type="text"
                    id="fullname"
                    name="fullname"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($values["fullname"] ?? ""); ?>"
                    minlength="2"
                    maxlength="100"
                    required
                >

                <label for="email">Email:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($values["email"] ?? ""); ?>"
                    maxlength="100"
                    required
                >

                <label for="phone">Phone Number:</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="01XXXXXXXXX"
                    inputmode="numeric"
                    pattern="01[3-9][0-9]{8}"
                    maxlength="11"
                    value="<?php echo htmlspecialchars($values["phone"] ?? ""); ?>"
                    required
                >

                <label for="gender">Gender:</label>

                <select id="gender" name="gender" required>

                    <option value="">Select Gender</option>

                    <option
                        value="male"
                        <?php echo (($values["gender"] ?? "") === "male") ? "selected" : ""; ?>
                    >
                        Male
                    </option>

                    <option
                        value="female"
                        <?php echo (($values["gender"] ?? "") === "female") ? "selected" : ""; ?>
                    >
                        Female
                    </option>

                </select>

                <label for="password">Password:</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    minlength="8"
                    required
                >

                <label for="confirm_password">Confirm Password:</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Enter your password again"
                    minlength="8"
                    required
                >

                <input type="submit" value="Register">

                <input type="reset" value="Clear Form">

            </form>

            <p style="text-align: center; margin-top: 20px;">

                Already have an account?

                <a href="customer_login.php">Login here</a>

            </p>

            <p style="text-align: center;">

                <a href="/cineVerse/cineVerse/views/home.html">
                    Back to Home
                </a>

            </p>

        </div>

    </div>

</body>

</html>
