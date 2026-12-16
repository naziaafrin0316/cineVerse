
<?php
include "../CONTROL/upcoming_control.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upcoming Movies</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <h1 id="main-title">MovieBook</h1>
    <h2>Upcoming Movies</h2>

    <p>Welcome to the Upcoming Movies section.</p>

    <a href="../upcoming.html">Upcoming Movies</a> |
    <a href="../new-movies.html">New Movies</a> |
    <a href="../time-slot.html">Time Slot</a> |
    <a href="../venue.html">Venue</a> |
    <a href="../seats.html">Available Seats</a> |
    <a href="../payment.html">Payment</a>

    <hr>

    <form action="" method="POST">

        <!-- Movie 1 -->
        <h3>Movie 1: Space Adventure</h3>

        <p>Genre: Science Fiction</p>
        <p>Release Date: 25 October 2026</p>

        <input type="radio" name="movie"
        value="Space Adventure"
        <?php if (($movie ?? "") == "Space Adventure") echo "checked"; ?>>

        Select Space Adventure

        <hr>

        <!-- Movie 2 -->
        <h3>Movie 2: The Lost City</h3>

        <p>Genre: Adventure</p>
        <p>Release Date: 02 November 2026</p>

        <input type="radio" name="movie"
        value="The Lost City"
        <?php if (($movie ?? "") == "The Lost City") echo "checked"; ?>>

        Select The Lost City

        <hr>

        <!-- Movie 3 -->
        <h3>Movie 3: Mystery Night</h3>

        <p>Genre: Mystery</p>
        <p>Release Date: 10 November 2026</p>

        <input type="radio" name="movie"
        value="Mystery Night"
        <?php if (($movie ?? "") == "Mystery Night") echo "checked"; ?>>

        Select Mystery Night

        <hr>

        <span style="color:red;">
            <?php echo $movieError; ?>
        </span>

        <br><br>

        <input type="submit" name="submit" value="View Show Time">

    </form>

    <p id="message"></p>

    

</body>
</html>
