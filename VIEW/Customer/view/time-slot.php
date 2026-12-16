
<?php
include_once "../CONTROL/timeslot_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Time Slot</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <h1>MovieBook</h1>
    <h2>Select Time Slot</h2>

    <a href="../upcoming.html">Upcoming Movies</a> |
    <a href="../new-movies.html">New Movies</a> |
    <a href="../time-slot.html">Time Slot</a> |
    <a href="../venue.html">Venue</a> |
    <a href="../seats.html">Available Seats</a> |
    <a href="../payment.html">Payment</a>

    <hr>

    <p>Select your preferred show time:</p>

    <form action="" method="POST">

        <!-- Time 1 -->
        <input type="radio" name="time" value="10 AM"
        <?php if (($time ?? "") == "10 AM") echo "checked"; ?>>

        10:00 AM

        <br><br>

        <!-- Time 2 -->
        <input type="radio" name="time" value="1 PM"
        <?php if (($time ?? "") == "1 PM") echo "checked"; ?>>

        01:00 PM

        <br><br>

        <!-- Time 3 -->
        <input type="radio" name="time" value="4 PM"
        <?php if (($time ?? "") == "4 PM") echo "checked"; ?>>

        04:00 PM

        <br><br>

        <!-- Time 4 -->
        <input type="radio" name="time" value="7 PM"
        <?php if (($time ?? "") == "7 PM") echo "checked"; ?>>

        07:00 PM

        <br><br>

        <span style="color:red;">
            <?php echo $timeError; ?>
        </span>

        <br><br>

        <input type="submit" name="submit"
        value="Continue to Venue">

    </form>

    <p id="message"></p>



</body>
</html>
