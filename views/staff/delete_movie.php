
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["staff_id"]) ||
    ($_SESSION["user_role"] ?? "") !== "staff"
) {
    header("Location: /cineVerse/cineVerse/views/login.html");
    exit;
}

$movieList = $movieList ?? [];
$error = $error ?? "";
$success = $success ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Movie - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

</head>

<body>

    <div class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="/cineVerse/cineVerse/views/staff/staff_dashboard.php">
                Dashboard
            </a>

            <a href="/cineVerse/cineVerse/controllers/addMovie.php">
                Add Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageMovies.php">
                Manage Movies
            </a>

            <a href="/cineVerse/cineVerse/controllers/updateMovie.php">
                Update Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/deleteMovie.php" class="active">
                Delete Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageShowtimes.php">
                Manage Showtime
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageBookingHistory.php">
                Booking History
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($_SESSION["staff_name"] ?? "Staff"); ?>

            ||

            <a href="/cineVerse/cineVerse/controllers/staffLogout.php">
                Logout
            </a>

        </div>

    </div>


    <div class="main-content">

        <div class="table-container">

            <h1>Delete Movie</h1>


            <?php if ($error !== "") { ?>

                <p style="color: #e50914; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php } ?>


            <?php if ($success !== "") { ?>

                <p style="color: green; text-align: center;">
                    <?php echo htmlspecialchars($success); ?>
                </p>

            <?php } ?>


            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Poster</th>
                        <th>Movie Name</th>
                        <th>Genre</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($movieList) > 0) { ?>

                        <?php foreach ($movieList as $movie) { ?>

                            <tr>

                                <td>
                                    <?php echo (int) $movie["movie_id"]; ?>
                                </td>

                                <td>

                                    <?php if (!empty($movie["thumbnail"])) { ?>

                                        <img
                                            src="/cineVerse/cineVerse/views/assets/images/posters/<?php echo rawurlencode(basename($movie["thumbnail"])); ?>"
                                            alt="Movie Poster"
                                            width="60"
                                        >

                                    <?php } else { ?>

                                        No Poster

                                    <?php } ?>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($movie["movie_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($movie["genre"] ?? "Not specified"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($movie["movie_status"]); ?>
                                </td>

                                <td>

                                    <form
                                        method="POST"
                                        action="/cineVerse/cineVerse/controllers/deleteMovie.php"
                                        onsubmit="return confirm('Are you sure you want to delete this movie?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="movie_id"
                                            value="<?php echo (int) $movie["movie_id"]; ?>"
                                        >

                                        <label style="display: block; margin-bottom: 8px;">

                                            <input
                                                type="checkbox"
                                                name="confirm"
                                                value="yes"
                                                required
                                            >

                                            Confirm deletion

                                        </label>

                                        <button type="submit">
                                            Delete Movie
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="6" style="text-align: center;">
                                No movies found.
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <div class="footer">

        <div class="footer-left">

            <h1>CineVerse</h1>

            <p>
                Level 8 of the Bashundhara City Shopping<br>
                Complex at 13/3 Ka, Panthapath, Tejgaon,<br>
                Dhaka 1205
            </p>

        </div>

        <div class="footer-right">

            <h1>Contact</h1>

            <p>cineverse@gmail.com</p>

            <p>017xxxxxxxx</p>

        </div>

    </div>

</body>

</html>
