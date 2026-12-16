
<?php
include "../CONTROL/newmovies_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Movies</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <h1>MovieBook</h1>
    <h2>New Movies</h2>

    <a href="../upcoming.html">Upcoming Movies</a> |
    <a href="../new-movies.html">New Movies</a> |
    <a href="../time-slot.html">Time Slot</a> |
    <a href="../venue.html">Venue</a> |
    <a href="../seats.html">Available Seats</a> |
    <a href="../payment.html">Payment</a>

    <hr>

    <form action="" method="POST">

        <!-- Movie 1 -->
        <h3>Ocean World</h3>

        <p>Genre: Adventure</p>
        <p>Duration: 2 Hours 10 Minutes</p>
        <p>Ticket Price: 450TK</p>

        <input type="radio" name="movie"
        value="Ocean World"
        <?php if (($movie ?? "") == "Ocean World") echo "checked"; ?>>

        Select Ocean World

        <hr>

        <!-- Movie 2 -->
        <h3>Funny Family</h3>

        <p>Genre: Comedy</p>
        <p>Duration: 1 Hour 50 Minutes</p>
        <p>Ticket Price: 400TK</p>

        <input type="radio" name="movie"
        value="Funny Family"
        <?php if (($movie ?? "") == "Funny Family") echo "checked"; ?>>

        Select Funny Family

        <hr>

        <!-- Movie 3 -->
        <h3>Night Chase</h3>

        <p>Genre: Action</p>
        <p>Duration: 2 Hours 5 Minutes</p>
        <p>Ticket Price: 500TK</p>

        <input type="radio" name="movie"
        value="Night Chase"
        <?php if (($movie ?? "") == "Night Chase") echo "checked"; ?>>

        Select Night Chase

        <hr>

        <span style="color:red;">
            <?php echo $movieError; ?>
        </span>

        <br><br>

        <input type="submit" name="submit" value="Book Now">

    </form>

    <p id="message"></p>

    <script src="../JS/script.js"></script>

</body>
</html>
