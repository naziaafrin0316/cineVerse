
<?php

$nameError = $emailError = $phoneError = "";
$methodError = "";

$bkashNumberError = $bkashReferenceError = "";
$nagadNumberError = $nagadReferenceError = "";

$cardholderError = $cardNumberError = $expiryError = "";

$customer_name = $email = $phone = "";
$payment_method = "";

$bkash_number = $bkash_reference = "";
$nagad_number = $nagad_reference = "";

$cardholder_name = $card_number = $expiry_date = "";

$hasError = 0;


if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $customer_name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    $payment_method = $_POST["payment_method"] ?? "";

    
    $bkash_number = trim($_POST["bkash_number"] ?? "");
    $bkash_reference = trim($_POST["bkash_reference"] ?? "");

    $nagad_number = trim($_POST["nagad_number"] ?? "");
    $nagad_reference = trim($_POST["nagad_reference"] ?? "");

    $cardholder_name = trim($_POST["cardholder_name"] ?? "");
    $card_number = trim($_POST["card_number"] ?? "");
    $expiry_date = trim($_POST["expiry_date"] ?? "");


    
    if (empty($customer_name)) {

        $nameError = "Name cannot be empty.";
        $hasError = 1;

    }
    elseif (!preg_match("/^[A-Za-z ]+$/", $customer_name)) {

        $nameError = "Name must contain only letters and spaces.";
        $hasError = 1;

    }


    
    if (empty($email)) {

        $emailError = "Email cannot be empty.";
        $hasError = 1;

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $emailError = "Please enter a valid email address.";
        $hasError = 1;

    }



    if (empty($phone)) {

        $phoneError = "Phone number cannot be empty.";
        $hasError = 1;

    }
    elseif (!ctype_digit($phone)) {

        $phoneError = "Phone number must contain only digits.";
        $hasError = 1;

    }
    elseif (!preg_match("/^+880[0-9]{9}$/", $phone)) {
    $phoneError = "Phone number must start with +880 and contain exactly 11 digits.";
    $hasError = 1;
    }
    
    if (empty($payment_method)) {

        $methodError = "Please select a payment method.";
        $hasError = 1;

    }
    elseif (!in_array($payment_method, array("bKash", "Nagad", "Card"))) {

        $methodError = "Invalid payment method.";
        $hasError = 1;

    }


    
    if ($payment_method == "bKash") {

        if (empty($bkash_number)) {

            $bkashNumberError = "bKash number cannot be empty.";
            $hasError = 1;

        }
        elseif (!ctype_digit($bkash_number)) {

            $bkashNumberError = "bKash number must contain only digits.";
            $hasError = 1;

        }
        elseif (strlen($bkash_number) != 11) {

            $bkashNumberError = "bKash number must be exactly 11 digits.";
            $hasError = 1;

        }

        if (empty($bkash_reference)) {

            $bkashReferenceError = "Transaction reference cannot be empty.";
            $hasError = 1;

        }

    }


    if ($payment_method == "Nagad") {

        if (empty($nagad_number)) {

            $nagadNumberError = "Nagad number cannot be empty.";
            $hasError = 1;

        }
        elseif (!ctype_digit($nagad_number)) {

            $nagadNumberError = "Nagad number must contain only digits.";
            $hasError = 1;

        }
        elseif (strlen($nagad_number) != 11) {

            $nagadNumberError = "Nagad number must be exactly 11 digits.";
            $hasError = 1;

        }

        if (empty($nagad_reference)) {

            $nagadReferenceError = "Transaction reference cannot be empty.";
            $hasError = 1;

        }

    }


    if ($payment_method == "Card") {

        if (empty($cardholder_name)) {

            $cardholderError = "Cardholder name cannot be empty.";
            $hasError = 1;

        }
        elseif (!preg_match("/^[A-Za-z ]+$/", $cardholder_name)) {

            $cardholderError = "Cardholder name must contain only letters.";
            $hasError = 1;

        }


        if (empty($card_number)) {

            $cardNumberError = "Card number cannot be empty.";
            $hasError = 1;

        }
        elseif (!ctype_digit($card_number)) {

            $cardNumberError = "Card number must contain only digits.";
            $hasError = 1;

        }
        elseif (strlen($card_number) != 16) {

            $cardNumberError = "Card number must be exactly 16 digits.";
            $hasError = 1;

        }


        
        if (empty($expiry_date)) {

            $expiryError = "Expiry date cannot be empty.";
            $hasError = 1;

        }
        else {

            $dateParts = explode("-", $expiry_date);

            if (
                count($dateParts) != 2 ||
                !ctype_digit($dateParts[0]) ||
                !ctype_digit($dateParts[1])
            ) {

                $expiryError = "Invalid expiry date.";
                $hasError = 1;

            }
            else {

                $year = (int)$dateParts[0];
                $month = (int)$dateParts[1];

                if (!checkdate($month, 1, $year)) {

                    $expiryError = "Invalid expiry month.";
                    $hasError = 1;

                }
                elseif (
                    $year < (int)date("Y") ||
                    ($year == (int)date("Y") &&
                    $month < (int)date("m"))
                ) {

                    $expiryError = "Card has expired.";
                    $hasError = 1;

                }

            }

        }

    }


    
    if ($hasError == 0) {

        header("Location: ../payment-success.html");
        exit();

    }

}

?>
