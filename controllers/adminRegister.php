
<?php

$errors = array(
    "fullname" => "",
    "email" => "",
    "phone" => "",
    "password" => "",
    "confirm_password" => ""
);

$successMessage = "";

$fullname = "";
$email = "";
$phone = "";
$password = "";
$confirmPassword = "";


// Form Submit Event
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Values
    $fullname = isset($_POST["fullname"]) ? trim($_POST["fullname"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $phone = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirmPassword = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";


    // 1. Name Validation
    if (empty($fullname)) {

        $errors["fullname"] = "Name cannot be empty.";

    }
    else if (!preg_match("/^[A-Za-z ]+$/", $fullname)) {

        $errors["fullname"] = "Name should contain only letters.";

    }


    // 2. Email Validation
    if (empty($email)) {

        $errors["email"] = "Email cannot be empty.";

    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors["email"] = "Enter a valid email address.";

    }


    // 3. Phone Number Validation
    if (empty($phone)) {

        $errors["phone"] = "Phone number cannot be empty.";

    }
    else if (strlen($phone) != 11 || !ctype_digit($phone)) {

        $errors["phone"] = "Phone number must contain exactly 11 digits.";

    }


    // 4. Password Validation
    if (empty($password)) {

        $errors["password"] = "Password cannot be empty.";

    }
    else if (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) {

        $errors["password"] = "Password must contain at least 6 characters and one number.";

    }


    // 5. Confirm Password Validation
    if (empty($confirmPassword)) {

        $errors["confirm_password"] = "Please confirm your password.";

    }
    else if (strcmp($password, $confirmPassword) != 0) {

        $errors["confirm_password"] = "Passwords do not match.";

    }


    // Display Success Message
    if (
        empty($errors["fullname"]) &&
        empty($errors["email"]) &&
        empty($errors["phone"]) &&
        empty($errors["password"]) &&
        empty($errors["confirm_password"])
    ) {

        $successMessage = "Registration Successful!";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - CineVerse</title>

    <link rel="stylesheet" href="../views/css/register.css">
</head>

<body>

    <header class="navbar">

        <a href="../views/home.html" class="logo">CineVerse</a>

        <nav>
            <a href="../views/home.html">Home</a>
            <a href="../views/login.html">Login</a>
            <a href="../views/adminRegister.html" class="active">Admin Register</a>
        </nav>

    </header>


    <main class="main-content">

        <form id="register-container" method="POST" action="adminRegister.php" novalidate>

            <span class="register-badge">CineVerse</span>

            <h1 class="register-title">Create Account</h1>

            <p class="register-description">
                Join CineVerse and book your favorite movies.
            </p>


            <!-- Full Name -->
            <div class="form-group">

                <label for="fullname">Full Name</label>

                <input
                    type="text"
                    id="fullname"
                    name="fullname"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($fullname); ?>"
                >

                <p id="fullname-error" class="field-error"><?php echo htmlspecialchars($errors["fullname"]); ?></p>

            </div>


            <!-- Email -->
            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($email); ?>"
                >

                <p id="email-error" class="field-error"><?php echo htmlspecialchars($errors["email"]); ?></p>

            </div>


            <!-- Phone Number -->
            <div class="form-group">

                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="Enter your phone number"
                    value="<?php echo htmlspecialchars($phone); ?>"
                >

                <p id="phone-error" class="field-error"><?php echo htmlspecialchars($errors["phone"]); ?></p>

            </div>


            <!-- Password -->
            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                >

                <p id="password-error" class="field-error"><?php echo htmlspecialchars($errors["password"]); ?></p>

            </div>


            <!-- Confirm Password -->
            <div class="form-group">

                <label for="confirm-password">Confirm Password</label>

                <input
                    type="password"
                    id="confirm-password"
                    name="confirm_password"
                    placeholder="Re-enter your password"
                >

                <p id="confirm-password-error" class="field-error"><?php echo htmlspecialchars($errors["confirm_password"]); ?></p>

            </div>


            <!-- Success Message -->
            <p id="register-message" class="register-message">
                <?php echo htmlspecialchars($successMessage); ?>
            </p>


            <button type="submit" class="submit-button">
                Create Account
            </button>


            <p class="login-link">
                Already have an account?
                <a href="../views/login.html">Login here</a>
            </p>

        </form>

    </main>


    <footer class="footer">
        <p>&copy; 2026 CineVerse. All rights reserved.</p>
    </footer>

</body>

</html>
