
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
$selectedMovie = $selectedMovie ?? null;
$selectedMovieId = $selectedMovieId ?? 0;
$error = $error ?? "";
$success = $success ?? "";
$values = $values ?? [];

$genres = [
    "Unspecified",
    "Action",
    "Comedy",
    "Horror",
    "Romance",
    "Drama",
    "Thriller",
    "Science Fiction",
    "Animation"
];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Movie - CineVerse</title>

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

            <a href="/cineVerse/cineVerse/controllers/updateMovie.php" class="active">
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
            <?php echo htmlspecialchars($_SESSION["staff_name"] ?? "Staff"); ?>

            ||

            <a href="/cineVerse/cineVerse/controllers/staffLogout.php">
                Logout
            </a>

        </div>

    </div>


    <div class="main-content">

        <div class="form-container">

            <h1>Update Movie</h1>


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


            <!-- Select Movie -->

            <form
                method="GET"
                action="/cineVerse/cineVerse/controllers/updateMovie.php"
            >

                <label for="movie_id">Select Movie:</label>

                <select
                    id="movie_id"
                    name="movie_id"
                    onchange="this.form.submit()"
                    required
                >

                    <option value="">Choose Movie</option>

                    <?php foreach ($movieList as $movie) { ?>

                        <option
                            value="<?php echo (int) $movie["movie_id"]; ?>"
                            <?php echo ($selectedMovieId == $movie["movie_id"]) ? "selected" : ""; ?>
                        >

                            <?php
                            echo htmlspecialchars(
                                $movie["movie_name"] .
                                " (ID: " . $movie["movie_id"] . ")"
                            );
                            ?>

                        </option>

                    <?php } ?>

                </select>

                <noscript>
                    <input type="submit" value="Load Movie">
                </noscript>

            </form>


            <?php if ($selectedMovie) { ?>

                <?php

                $movieName = $values["movieName"] ?? $selectedMovie["movie_name"];

                $duration = $values["duration"] ?? $selectedMovie["movie_duration"];

                $genre = $values["genre"] ?? $selectedMovie["genre"];

                $releaseDate = $values["releaseDate"]
                    ?? ($selectedMovie["release_date"] ?? "");

                $language = $values["language"] ?? $selectedMovie["language"];

                $description = $values["description"]
                    ?? ($selectedMovie["description"] ?? "");

                $movieType = $values["movieType"] ?? $selectedMovie["movie_type"];

                $movieStatus = $values["movieStatus"] ?? $selectedMovie["movie_status"];

                $available = $values["available"]
                    ?? (int) $selectedMovie["available"];

                ?>


                <!-- Current Poster -->

                <?php if (!empty($selectedMovie["thumbnail"])) { ?>

                    <p>Current Movie Poster:</p>

                    <img
                        src="/cineVerse/cineVerse/views/assets/images/posters/<?php echo rawurlencode(basename($selectedMovie["thumbnail"])); ?>"
                        alt="Current Movie Poster"
                        width="120"
                        style="display: block; margin-bottom: 15px;"
                    >

                <?php } ?>


                <!-- Update Movie Form -->

                <form
                    method="POST"
                    action="/cineVerse/cineVerse/controllers/updateMovie.php"
                >

                    <input
                        type="hidden"
                        name="movie_id"
                        value="<?php echo (int) $selectedMovie["movie_id"]; ?>"
                    >


                    <label for="movieName">Movie Name:</label>

                    <input
                        type="text"
                        id="movieName"
                        name="movieName"
                        value="<?php echo htmlspecialchars($movieName); ?>"
                        required
                    >


                    <label for="genre">Genre:</label>

                    <select id="genre" name="genre" required>

                        <option value="">Select Genre</option>

                        <?php foreach ($genres as $genreOption) { ?>

                            <option
                                value="<?php echo htmlspecialchars($genreOption); ?>"
                                <?php echo ($genre === $genreOption) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($genreOption); ?>
                            </option>

                        <?php } ?>

                    </select>


                    <label for="releaseDate">Release Date:</label>

                    <input
                        type="date"
                        id="releaseDate"
                        name="releaseDate"
                        value="<?php echo htmlspecialchars($releaseDate); ?>"
                    >


                    <label for="duration">Duration:</label>

                    <input
                        type="text"
                        id="duration"
                        name="duration"
                        value="<?php echo htmlspecialchars($duration); ?>"
                        placeholder="Example: 120 minutes"
                        required
                    >


                    <label for="language">Language:</label>

                    <input
                        type="text"
                        id="language"
                        name="language"
                        value="<?php echo htmlspecialchars($language); ?>"
                        required
                    >


                    <label for="description">Description:</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="5000"
                    ><?php echo htmlspecialchars($description); ?></textarea>


                    <label>Movie Type:</label>

                    <div class="gender-options">

                        <input
                            type="radio"
                            id="movie2D"
                            name="movieType"
                            value="2D"
                            <?php echo ($movieType === "2D") ? "checked" : ""; ?>
                            required
                        >

                        <label for="movie2D">2D</label>

                        <input
                            type="radio"
                            id="movie3D"
                            name="movieType"
                            value="3D"
                            <?php echo ($movieType === "3D") ? "checked" : ""; ?>
                        >

                        <label for="movie3D">3D</label>

                    </div>


                    <label for="movieStatus">Movie Status:</label>

                    <select id="movieStatus" name="movieStatus" required>

                        <option
                            value="Now Showing"
                            <?php echo ($movieStatus === "Now Showing") ? "selected" : ""; ?>
                        >
                            Now Showing
                        </option>

                        <option
                            value="Upcoming"
                            <?php echo ($movieStatus === "Upcoming") ? "selected" : ""; ?>
                        >
                            Upcoming
                        </option>

                    </select>


                    <div class="gender-options">

                        <input
                            type="checkbox"
                            id="available"
                            name="available"
                            value="1"
                            <?php echo ((int) $available === 1) ? "checked" : ""; ?>
                        >

                        <label for="available">Movie Available</label>

                    </div>


                    <input type="submit" value="Update Movie">

                </form>


            <?php } else if ($selectedMovieId > 0) { ?>

                <p style="color: #e50914; text-align: center;">
                    Movie not found.
                </p>

            <?php } else { ?>

                <p style="text-align: center;">
                    Select a movie to update its information.
                </p>

            <?php } ?>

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
