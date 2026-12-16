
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

    }

}

?>
