
<?php
include_once "../CONTROL/venue_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Venue</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <h1>MovieBook</h1>
    <h2>Select Cinema Venue</h2>

    <a href="../upcoming.html">Upcoming Movies</a> |
    <a href="../new-movies.html">New Movies</a> |
    <a href="../time-slot.html">Time Slot</a> |
    <a href="../venue.html">Venue</a> |
    <a href="../seats.html">Available Seats</a> |
    <a href="../payment.html">Payment</a>

    <hr>

    <p>Choose your preferred cinema hall:</p>

    <form action="" method="POST">

        <!-- Venue 1 -->
        <input type="radio" name="venue"
        value="Star Cineplex"
        <?php if (($venue ?? "") == "Star Cineplex") echo "checked"; ?>>

        Star Cineplex - Dhanmondi

        <p>Location: Dhanmondi, Dhaka</p>

        <hr>

        <!-- Venue 2 -->
        <input type="radio" name="venue"
        value="Blockbuster Cinemas"
        <?php if (($venue ?? "") == "Blockbuster Cinemas") echo "checked"; ?>>

        Blockbuster Cinemas - Jamuna

        <p>Location: Bashundhara, Dhaka</p>

        <hr>

        <!-- Venue 3 -->
        <input type="radio" name="venue"
        value="Cineplex Chattogram"
        <?php if (($venue ?? "") == "Cineplex Chattogram") echo "checked"; ?>>

        Cineplex - Chattogram

        <p>Location: Chattogram</p>

        <br>

        <span style="color:red;">
            <?php echo $venueError; ?>
        </span>

        <br><br>

        <input type="submit" name="submit"
        value="Continue to Seats">

    </form>

    <p id="message"></p>

    

</body>
</html>
