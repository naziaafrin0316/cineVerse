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

            header("Location: ../Customer/upcoming.html");
            exit();

        }
=======
<?php

$nameError = $phoneError = $passwordError = $hasError = "";

if (isset($_POST["register"])) {

    $name = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";

    $errors = array();

    // Name validation
    if (empty($name)) {
        $nameError = "Name cannot be empty.";
        $hasError = 1;
    }
    elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $nameError = "Name must contain only letters and spaces.";
        $hasError = 1;
    }

    // Phone validation
    if (empty($phone)) {
        $phoneError = "Phone number cannot be empty.";
        $hasError = 1;
    }
    elseif (!ctype_digit($phone)) {
        $phoneError = "Phone number must contain only digits.";
        $hasError = 1;
    }
    elseif (strlen($phone) != 11) {
        $phoneError = "Phone number must be exactly 11 digits.";
        $hasError = 1;
    }

    // Password validation
    if (empty($password)) {
        $passwordError = "Password cannot be empty.";
        $hasError = 1;
    }
    elseif (strlen($password) < 6) {
        $passwordError = "Password must be at least 6 characters.";
        $hasError = 1;
    }

    // If no error
    if (empty($hasError)) {

        header("Location: ../upcoming.html");
        exit();
>>>>>>> bb2e6ea (Add new cineVerse files)

    }

}

<<<<<<< HEAD
?>
=======
?>
>>>>>>> bb2e6ea (Add new cineVerse files)
