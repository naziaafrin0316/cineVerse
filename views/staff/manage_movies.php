
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["staff_id"]) ||
    $_SESSION["user_role"] !== "staff"
) {
    header("Location: staff_login.php");
    exit;
}

$movieList = is_array($GLOBALS["movieList"] ?? null)
    ? $GLOBALS["movieList"] : [];

$searchTerm = $GLOBALS["searchTerm"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Movies - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

    <script
        src="/cineVerse/cineVerse/views/staff/js/movie-search.js"
        defer
    ></script>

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

            <a href="/cineVerse/cineVerse/controllers/manageMovies.php" class="active">
                Manage Movies
            </a>

            <a href="/cineVerse/cineVerse/controllers/updateMovie.php">
                Update Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/deleteMovie.php">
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
            <?php echo htmlspecialchars($_SESSION["staff_name"]); ?>

            ||

            <a href="/cineVerse/cineVerse/controllers/staffLogout.php">
                Logout
            </a>

        </div>

    </div>


    <div class="main-content">

        <div class="table-container">

            <h1>Manage Movies</h1>


            <!-- AJAX Search -->

            <form
                id="movieSearchForm"
                method="GET"
                action="/cineVerse/cineVerse/controllers/manageMovies.php"
            >

                <input
                    type="text"
                    id="movieSearchInput"
                    name="search"
                    placeholder="Search by movie name or genre"
                    value="<?php echo htmlspecialchars($searchTerm); ?>"
                    style="width: 300px; padding: 10px; border: 1px solid #cccccc; border-radius: 5px;"
                >

                <button type="submit">
                    Search
                </button>

                <a
                    href="/cineVerse/cineVerse/controllers/manageMovies.php"
                    class="button"
                >
                    Show All
                </a>

            </form>


            <p
                id="movieSearchMessage"
                style="color: #666; font-size: 13px;"
            ></p>

            <br>


            <!-- Movie Table -->

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Poster</th>
                        <th>Movie Name</th>
                        <th>Genre</th>
                        <th>Duration</th>
                        <th>Release Date</th>
                        <th>Language</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Available</th>

                    </tr>

                </thead>

                <tbody id="movieTableBody">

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
                                            width="65"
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
                                    <?php echo htmlspecialchars($movie["movie_duration"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($movie["release_date"] ?? "Not specified"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($movie["language"] ?? "Not specified"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($movie["movie_type"] ?? "Not specified"); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($movie["movie_status"]); ?>
                                </td>

                                <td>
                                    <?php echo ((int) $movie["available"] === 1) ? "Yes" : "No"; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="10" style="text-align: center;">
                                No movies found.
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- Footer -->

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
