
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


// Handle Delete Request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $movieId = (int) ($_POST["movie_id"] ?? 0);
    $confirmed = isset($_POST["confirm"]);

    if ($movieId <= 0) {

        $_SESSION["delete_movie_error"] = "Invalid movie selection.";

    }
    else if (!$confirmed) {

        $_SESSION["delete_movie_error"] =
            "Please confirm before deleting the movie.";

    }
    else {

        $movie = getMovieById($movieId);

        if (!$movie) {

            $_SESSION["delete_movie_error"] = "Movie not found.";

        }
        else if (movieHasShowtimes($movieId)) {

            $_SESSION["delete_movie_error"] =
                "This movie cannot be deleted because it has scheduled showtimes.";

        }
        else if (deleteMovie($movieId)) {

            $_SESSION["delete_movie_success"] =
                "Movie deleted successfully!";

        }
        else {

            $_SESSION["delete_movie_error"] =
                "Unable to delete movie. Please try again.";

        }

    }

    header("Location: deleteMovie.php");
    exit;

}


// Display Movies
$movieList = getMovieList();

$error = $_SESSION["delete_movie_error"] ?? "";
$success = $_SESSION["delete_movie_success"] ?? "";

unset($_SESSION["delete_movie_error"]);
unset($_SESSION["delete_movie_success"]);


// Load View
require_once __DIR__ . "/../views/staff/delete_movie.php";

?>
