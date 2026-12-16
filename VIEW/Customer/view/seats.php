
<?php
include_once "../CONTROL/seats_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Seats</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <h1>MovieBook</h1>
    <h2>Available Seats and Seat Selection</h2>

    <a href="../upcoming.html">Upcoming Movies</a> |
    <a href="../new-movies.html">New Movies</a> |
    <a href="../time-slot.html">Time Slot</a> |
    <a href="../venue.html">Venue</a> |
    <a href="../seats.html">Available Seats</a> |
    <a href="../payment.html">Payment</a>

    <hr>

    <h3>Screen</h3>
    <p>---------------- SCREEN ----------------</p>

    <h3>Select Your Seats</h3>

    <form action="" method="POST">

        <!-- Row A -->
        <p>Row A</p>

        <input type="checkbox" name="seat[]" value="A1"
        <?php if (in_array("A1", $seats)) echo "checked"; ?>> A1

        <input type="checkbox" name="seat[]" value="A2"
        <?php if (in_array("A2", $seats)) echo "checked"; ?>> A2

        <input type="checkbox" name="seat[]" value="A3"
        <?php if (in_array("A3", $seats)) echo "checked"; ?>> A3

        <input type="checkbox" name="seat[]" value="A4"
        <?php if (in_array("A4", $seats)) echo "checked"; ?>> A4

        <hr>

        <!-- Row B -->
        <p>Row B</p>

        <input type="checkbox" name="seat[]" value="B1"
        <?php if (in_array("B1", $seats)) echo "checked"; ?>> B1

        <input type="checkbox" name="seat[]" value="B2"
        <?php if (in_array("B2", $seats)) echo "checked"; ?>> B2

        <input type="checkbox" name="seat[]" value="B3"
        <?php if (in_array("B3", $seats)) echo "checked"; ?>> B3

        <input type="checkbox" name="seat[]" value="B4"
        <?php if (in_array("B4", $seats)) echo "checked"; ?>> B4

        <hr>

        <!-- Row C -->
        <p>Row C</p>

        <input type="checkbox" name="seat[]" value="C1"
        <?php if (in_array("C1", $seats)) echo "checked"; ?>> C1

        <input type="checkbox" name="seat[]" value="C2"
        <?php if (in_array("C2", $seats)) echo "checked"; ?>> C2

        <input type="checkbox" name="seat[]" value="C3" disabled>
        C3 (Booked)

        <input type="checkbox" name="seat[]" value="C4"
        <?php if (in_array("C4", $seats)) echo "checked"; ?>> C4

        <br><br>

        <span style="color:red;">
            <?php echo $seatError; ?>
        </span>

        <br><br>

        <input type="submit" name="submit"
        value="Continue to Payment">

    </form>

    

</body>
</html>
