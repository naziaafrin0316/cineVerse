
<?php
include_once "../CONTROL/payment_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Details</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <h1>MovieBook</h1>
    <h2>Payment Details</h2>

    <a href="../upcoming.html">Upcoming Movies</a> |
    <a href="../new-movies.html">New Movies</a> |
    <a href="../time-slot.html">Time Slot</a> |
    <a href="../venue.html">Venue</a> |
    <a href="../seats.html">Available Seats</a> |
    <a href="../payment.html">Payment</a>

    <hr>

    <h3>Customer Information</h3>

    <form action="" method="POST">

        <!-- Customer Name -->
        Name:
        <input type="text" name="customer_name"
        value="<?php echo htmlspecialchars($customer_name); ?>">

        <br>

        <span style="color:red;">
            <?php echo $nameError; ?>
        </span>

        <br><br>

        <!-- Email -->
        Email:
        <input type="text" name="email"
        value="<?php echo htmlspecialchars($email); ?>">

        <br>

        <span style="color:red;">
            <?php echo $emailError; ?>
        </span>

        <br><br>

        <!-- Phone -->
        Phone Number:
        <input type="tel" name="phone"
        value="<?php echo htmlspecialchars($phone); ?>">

        <br>

        <span style="color:red;">
            <?php echo $phoneError; ?>
        </span>

        <br><br>

        <h3>Select Payment Method</h3>

        <input type="radio" name="payment_method"
        value="bKash"
        <?php if ($payment_method == "bKash") echo "checked"; ?>>
        bKash

        <br><br>

        <input type="radio" name="payment_method"
        value="Nagad"
        <?php if ($payment_method == "Nagad") echo "checked"; ?>>
        Nagad

        <br><br>

        <input type="radio" name="payment_method"
        value="Card"
        <?php if ($payment_method == "Card") echo "checked"; ?>>
        Credit/Debit Card

        <br>

        <span style="color:red;">
            <?php echo $methodError; ?>
        </span>

        <hr>

        <h3>bKash Payment Information</h3>

        bKash Account Number:
        <input type="tel" name="bkash_number"
        placeholder="01XXXXXXXXX"
        value="<?php echo htmlspecialchars($bkash_number); ?>">

        <br>

        <span style="color:red;">
            <?php echo $bkashNumberError; ?>
        </span>

        <br><br>

        bKash Transaction Reference:
        <input type="text" name="bkash_reference"
        value="<?php echo htmlspecialchars($bkash_reference); ?>">

        <br>

        <span style="color:red;">
            <?php echo $bkashReferenceError; ?>
        </span>

        <br><br>

        <hr>

        <h3>Nagad Payment Information</h3>

        Nagad Account Number:
        <input type="tel" name="nagad_number"
        placeholder="01XXXXXXXXX"
        value="<?php echo htmlspecialchars($nagad_number); ?>">

        <br>

        <span style="color:red;">
            <?php echo $nagadNumberError; ?>
        </span>

        <br><br>

        Nagad Transaction Reference:
        <input type="text" name="nagad_reference"
        value="<?php echo htmlspecialchars($nagad_reference); ?>">

        <br>

        <span style="color:red;">
            <?php echo $nagadReferenceError; ?>
        </span>

        <br><br>

        <hr>

        <h3>Credit/Debit Card Information</h3>

        Cardholder Name:
        <input type="text" name="cardholder_name"
        value="<?php echo htmlspecialchars($cardholder_name); ?>">

        <br>

        <span style="color:red;">
            <?php echo $cardholderError; ?>
        </span>

        <br><br>

        Card Number:
        <input type="text" name="card_number"
        value="<?php echo htmlspecialchars($card_number); ?>">

        <br>

        <span style="color:red;">
            <?php echo $cardNumberError; ?>
        </span>

        <br><br>

        Expiry Date:
        <input type="month" name="expiry_date"
        value="<?php echo htmlspecialchars($expiry_date); ?>">

        <br>

        <span style="color:red;">
            <?php echo $expiryError; ?>
        </span>

        <br><br>

        <hr>

        <input type="submit" name="pay"
        value="Complete Payment">

        <input type="reset" value="Reset">

    </form>

    <br>

    <a href="../seats.html">Back to Select Seats</a>

    <br><br>

    <a href="../upcoming.html">Back to Home</a>

    

</body>
</html>
