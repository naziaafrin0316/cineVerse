
<?php

session_start();

if (
    !isset($_SESSION["staff_id"]) ||
    !isset($_SESSION["user_role"]) ||
    $_SESSION["user_role"] !== "staff"
) {
    header("Location: ../views/staff/staff_login.php");
    exit;
}

require_once __DIR__ . "/../models/movieModel.php";


// Handle Update Form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $movieId = (int) ($_POST["movie_id"] ?? 0);

    $movieName = trim($_POST["movieName"] ?? "");
    $duration = trim($_POST["duration"] ?? "");
    $genre = trim($_POST["genre"] ?? "");
    $releaseDate = trim($_POST["releaseDate"] ?? "");
    $language = trim($_POST["language"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $movieType = trim($_POST["movieType"] ?? "");
    $movieStatus = trim($_POST["movieStatus"] ?? "");

    $available = isset($_POST["available"]) ? 1 : 0;

    $error = "";

    $existingMovie = getMovieById($movieId);


    // Check Movie
    if ($movieId <= 0 || !$existingMovie) {

        $error = "Please select a valid movie.";

    }

    // Validate Movie Name
    else if (strlen($movieName) < 2 || strlen($movieName) > 100) {

        $error = "Movie name must contain between 2 and 100 characters.";

    }

    // Validate Duration
    else if ($duration === "" || strlen($duration) > 50) {

        $error = "Enter a valid movie duration.";

    }

    // Validate Genre
    else if (!in_array($genre, [
        "Unspecified",
        "Action",
        "Comedy",
        "Horror",
        "Romance",
        "Drama",
        "Thriller",
        "Science Fiction",
        "Animation"
    ], true)) {

        $error = "Please select a valid genre.";

    }

    // Validate Release Date
    else if (
        $releaseDate !== "" &&
        (
            !DateTime::createFromFormat("!Y-m-d", $releaseDate) ||
            DateTime::createFromFormat("!Y-m-d", $releaseDate)->format("Y-m-d") !== $releaseDate
        )
    ) {

        $error = "Please enter a valid release date.";

    }

    // Validate Language
    else if ($language === "" || strlen($language) > 50) {

        $error = "Enter a valid movie language.";

    }

    // Validate Description
    else if (strlen($description) > 5000) {

        $error = "Movie description is too long.";

    }

    // Validate Movie Type
    else if (!in_array($movieType, ["2D", "3D"], true)) {

        $error = "Please select 2D or 3D.";

    }

    // Validate Movie Status
    else if (!in_array($movieStatus, ["Now Showing", "Upcoming"], true)) {

        $error = "Please select a valid movie status.";

    }


    // Update Database
    if ($error === "") {

        $releaseDateValue = ($releaseDate === "") ? null : $releaseDate;

        if (
            updateMovie(
                $movieId,
                $movieName,
                $duration,
                $genre,
                $releaseDateValue,
                $language,
                $description,
                $movieType,
                $movieStatus,
                $available
            )
        ) {

            $_SESSION["update_movie_success"] =
                "Movie updated successfully!";

            header("Location: updateMovie.php?movie_id=" . $movieId);
            exit;

        }
        else {

            $error = "Unable to update movie. Please try again.";

        }

    }


    // Preserve Values After Validation Error
    $_SESSION["update_movie_error"] = $error;

    $_SESSION["update_movie_values"] = [
        "movieName" => $movieName,
        "duration" => $duration,
        "genre" => $genre,
        "releaseDate" => $releaseDate,
        "language" => $language,
        "description" => $description,
        "movieType" => $movieType,
        "movieStatus" => $movieStatus,
        "available" => $available
    ];

    header("Location: updateMovie.php?movie_id=" . $movieId);
    exit;

}


// Load All Movies
$movieList = getMovieList();


// Load Selected Movie
$selectedMovieId = (int) ($_GET["movie_id"] ?? 0);

$selectedMovie = null;

if ($selectedMovieId > 0) {
    $selectedMovie = getMovieById($selectedMovieId);
}


// Retrieve Messages
$error = $_SESSION["update_movie_error"] ?? "";
$success = $_SESSION["update_movie_success"] ?? "";
$values = $_SESSION["update_movie_values"] ?? [];

unset($_SESSION["update_movie_error"]);
unset($_SESSION["update_movie_success"]);
unset($_SESSION["update_movie_values"]);


// Load View
require_once __DIR__ . "/../views/staff/update_movie.php";

?>
