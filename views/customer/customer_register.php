
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = $_SESSION["customer_register_errors"] ?? [];
$values = $_SESSION["customer_register_values"] ?? [];

if (!is_array($errors)) {
    $errors = [];
}

if (!is_array($values)) {
    $values = [];
}

unset($_SESSION["customer_register_errors"]);
unset($_SESSION["customer_register_values"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Registration - CineVerse</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .field-error {
            color: #e50914;
            font-size: 13px;
            margin-top: 5px;
            margin-bottom: 12px;
            display: block;
        }

        .general-error {
            color: #e50914;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

    </style>

</head>

<body>

    <div class="main-content">

        <div class="form-container">

            <h1>Customer Registration</h1>

            <p style="text-align: center;">
                Create your CineVerse account to book movie tickets.
            </p>

            <?php if (!empty($errors["general"])) { ?>

                <p class="general-error">
                    <?php echo htmlspecialchars($errors["general"]); ?>
                </p>

            <?php } ?>

            <form
                method="POST"
                action="../../controllers/customerRegister.php"
                novalidate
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

                <?php if (!empty($errors["fullname"])) { ?>
                    <span class="field-error">
                        <?php echo htmlspecialchars($errors["fullname"]); ?>
                    </span>
                <?php } ?>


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

                <?php if (!empty($errors["email"])) { ?>
                    <span class="field-error">
                        <?php echo htmlspecialchars($errors["email"]); ?>
                    </span>
                <?php } ?>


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

                <?php if (!empty($errors["phone"])) { ?>
                    <span class="field-error">
                        <?php echo htmlspecialchars($errors["phone"]); ?>
                    </span>
                <?php } ?>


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

                <?php if (!empty($errors["gender"])) { ?>
                    <span class="field-error">
                        <?php echo htmlspecialchars($errors["gender"]); ?>
                    </span>
                <?php } ?>


                <label for="password">Password:</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                >

                <?php if (!empty($errors["password"])) { ?>
                    <span class="field-error">
                        <?php echo htmlspecialchars($errors["password"]); ?>
                    </span>
                <?php } ?>


                <label for="confirm_password">Confirm Password:</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Enter your password again"
                >

                <?php if (!empty($errors["confirm_password"])) { ?>
                    <span class="field-error">
                        <?php echo htmlspecialchars($errors["confirm_password"]); ?>
                    </span>
                <?php } ?>


                <input type="submit" value="Register">

                <input type="reset" value="Clear Form">

            </form>

            <p style="text-align: center; margin-top: 20px;">

                Already have an account?

                <a href="../login.html">Login here</a>

            </p>

            <p style="text-align: center;">

                <a href="../home.html">
                    Back to Home
                </a>

            </p>

        </div>

    </div>

</body>

</html>
