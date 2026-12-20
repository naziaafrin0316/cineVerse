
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

$error = $error ?? "";
$success = $success ?? "";
$values = $values ?? [];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Movie - CineVerse</title>

    <link rel="stylesheet" href="/cineVerse/cineVerse/views/css/style.css">

</head>

<body>

    <div class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="/cineVerse/cineVerse/views/staff/staff_dashboard.php">
                Dashboard
            </a>

            <a href="/cineVerse/cineVerse/controllers/addMovie.php" class="active">
                Add Movie
            </a>

            <a href="/cineVerse/cineVerse/controllers/manageMovies.php">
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
            <?php echo htmlspecialchars($_SESSION["staff_name"] ?? "Staff"); ?>

            ||

            <a href="/cineVerse/cineVerse/controllers/staffLogout.php">
                Logout
            </a>

        </div>

    </div>


    <div class="main-content">

        <div class="form-container">

            <h1>Add New Movie</h1>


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


            <form
                method="POST"
                action="/cineVerse/cineVerse/controllers/addMovie.php"
                enctype="multipart/form-data"
            >

                <label for="movieName">Movie Name:</label>

                <input
                    type="text"
                    id="movieName"
                    name="movieName"
                    value="<?php echo htmlspecialchars($values["movieName"] ?? ""); ?>"
                    required
                >


                <label for="genre">Genre:</label>

                <select id="genre" name="genre" required>

                    <option value="">Select Genre</option>

                    <?php

                    $genres = [
                        "Action",
                        "Comedy",
                        "Horror",
                        "Romance",
                        "Drama",
                        "Thriller",
                        "Science Fiction",
                        "Animation"
                    ];

                    foreach ($genres as $genre) {

                    ?>

                        <option
                            value="<?php echo htmlspecialchars($genre); ?>"
                            <?php echo (($values["genre"] ?? "") === $genre) ? "selected" : ""; ?>
                        >
                            <?php echo htmlspecialchars($genre); ?>
                        </option>

                    <?php } ?>

                </select>


                <label for="releaseDate">Release Date:</label>

                <input
                    type="date"
                    id="releaseDate"
                    name="releaseDate"
                    value="<?php echo htmlspecialchars($values["releaseDate"] ?? ""); ?>"
                >


                <label for="duration">Duration (minutes):</label>

                <input
                    type="number"
                    id="duration"
                    name="duration"
                    min="1"
                    max="500"
                    value="<?php echo htmlspecialchars($values["duration"] ?? ""); ?>"
                    required
                >


                <label for="language">Language:</label>

                <input
                    type="text"
                    id="language"
                    name="language"
                    value="<?php echo htmlspecialchars($values["language"] ?? ""); ?>"
                    required
                >


                <label for="description">Movie Description:</label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="5000"
                ><?php echo htmlspecialchars($values["description"] ?? ""); ?></textarea>


                <label for="poster">Movie Poster:</label>

                <input
                    type="file"
                    id="poster"
                    name="poster"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    required
                >

                <p style="font-size: 12px; color: #666;">
                    Accepted formats: JPG, PNG, WEBP and GIF. Maximum size: 5 MB.
                </p>


                <label>Movie Type:</label>

                <div class="gender-options">

                    <input
                        type="radio"
                        id="movie2D"
                        name="movieType"
                        value="2D"
                        <?php echo (($values["movieType"] ?? "") === "2D") ? "checked" : ""; ?>
                        required
                    >

                    <label for="movie2D">2D</label>

                    <input
                        type="radio"
                        id="movie3D"
                        name="movieType"
                        value="3D"
                        <?php echo (($values["movieType"] ?? "") === "3D") ? "checked" : ""; ?>
                    >

                    <label for="movie3D">3D</label>

                </div>


                <label for="movieStatus">Movie Status:</label>

                <select id="movieStatus" name="movieStatus" required>

                    <option value="">Select Status</option>

                    <option
                        value="Now Showing"
                        <?php echo (($values["movieStatus"] ?? "") === "Now Showing") ? "selected" : ""; ?>
                    >
                        Now Showing
                    </option>

                    <option
                        value="Upcoming"
                        <?php echo (($values["movieStatus"] ?? "") === "Upcoming") ? "selected" : ""; ?>
                    >
                        Upcoming
                    </option>

                </select>


                <div class="gender-options">

                    <input
                        type="checkbox"
                        id="available"
                        name="available"
                        value="yes"
                        <?php echo !empty($values["available"]) ? "checked" : ""; ?>
                    >

                    <label for="available">Movie Available</label>

                </div>


                <input type="submit" value="Add Movie">

                <input type="reset" value="Clear">

            </form>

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
