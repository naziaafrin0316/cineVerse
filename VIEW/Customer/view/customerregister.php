<<<<<<< HEAD

<?php

if (isset($_POST["register"])) {

    if (empty(trim($_POST["fullname"]))) {
        echo "Name cannot be empty";
    }

    elseif (empty(trim($_POST["phone"]))) {
        echo "Phone number cannot be empty";
    }

    elseif (empty($_POST["password"])) {
        echo "Password cannot be empty";
    }

    else {

        $name = trim($_POST["fullname"]);
        $phone = trim($_POST["phone"]);
        $password = $_POST["password"];

        // Name validation
        if (!preg_match("/^[A-Za-z ]+$/", $name)) {
            echo "Name must contain only letters";
        }

        // Phone validation
        elseif (strlen($phone) != 11) {
            echo "Phone number must be exactly 11 digits";
        }

        elseif (!ctype_digit($phone)) {
            echo "Phone number must contain only digits";
        }

        // Password validation
        elseif (strlen($password) < 6) {
            echo "Password must be at least 6 characters";
        }

        else {

            header("Location: ../upcoming.html");
            exit();

        }

    }

}

?>
=======
<?php
include "../CONTROL/customerregister_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Registration</title>
<<<<<<<< HEAD:VIEW/Customer/customerregister.html
    <link rel="stylesheet" href="CSS/style.css">
   
========
    <link rel="stylesheet" href="../CSS/style.css">
>>>>>>>> bb2e6ea (Add new cineVerse files):VIEW/Customer/view/customerregister.php
</head>

<body>

    <h1>MovieBook</h1>
    <h2>Customer Registration Form</h2>

    <p>Create an account to book movie tickets.</p>

<<<<<<<< HEAD:VIEW/Customer/customerregister.html
    <form action="CONTROL/customerregister_control.php" method="post">
========
    <form action="" method="POST">
>>>>>>>> bb2e6ea (Add new cineVerse files):VIEW/Customer/view/customerregister.php

        <!-- Full Name -->
        <label for="fullname">Full Name:</label>
        <br>

        <input type="text" id="fullname"
        name="fullname"
<<<<<<<< HEAD:VIEW/Customer/customerregister.html
        placeholder="Enter your full name">
========
        placeholder="Enter your full name"
        value="<?php echo htmlspecialchars($name ?? ''); ?>">

        <br>

        <span style="color:red;">
            <?php echo $nameError; ?>
        </span>

>>>>>>>> bb2e6ea (Add new cineVerse files):VIEW/Customer/view/customerregister.php
        <br><br>


        <!-- Phone Number -->
        <label for="phone">Phone Number:</label>
        <br>

        <input type="tel" id="phone"
        name="phone"
        placeholder="01XXXXXXXXX"
        inputmode="numeric"
        minlength="11"
        maxlength="11"
        pattern="[0-9]{11}"
        title="Enter exactly 11 digits"
<<<<<<<< HEAD:VIEW/Customer/customerregister.html
        >
========
        value="<?php echo htmlspecialchars($phone ?? ''); ?>">

        <br>

        <span style="color:red;">
            <?php echo $phoneError; ?>
        </span>

>>>>>>>> bb2e6ea (Add new cineVerse files):VIEW/Customer/view/customerregister.php
        <br><br>


        <!-- Password -->
        <label for="password">Password:</label>
        <br>

        <input type="password" id="password"
        name="password"
        placeholder="Create a password">
<<<<<<<< HEAD:VIEW/Customer/customerregister.html
        <br><br>

        <input type="submit" name="register" value="Register">
        <input type="reset" value="Clear Form">

    </form>
    <p id="message"></p>
========

        <br>

        <span style="color:red;">
            <?php echo $passwordError; ?>
        </span>

        <br><br>


        <input type="submit" name="register" value="Register">

        <input type="reset" value="Clear Form">

    </form>

    <p id="message"></p>

>>>>>>>> bb2e6ea (Add new cineVerse files):VIEW/Customer/view/customerregister.php
    <hr>

    <p>Already have an account?</p>

    <script src="JS/script.js"></script>

</body>
</html>
>>>>>>> bb2e6ea (Add new cineVerse files)
