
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


// Retrieve Messages
$error = $_SESSION["add_movie_error"] ?? "";
$success = $_SESSION["add_movie_success"] ?? "";
$values = $_SESSION["add_movie_values"] ?? [];

unset($_SESSION["add_movie_error"]);
unset($_SESSION["add_movie_success"]);
unset($_SESSION["add_movie_values"]);


// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $movieName = trim($_POST["movieName"] ?? "");
    $genre = trim($_POST["genre"] ?? "");
    $releaseDate = trim($_POST["releaseDate"] ?? "");
    $durationInput = trim($_POST["duration"] ?? "");
    $language = trim($_POST["language"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $movieType = trim($_POST["movieType"] ?? "");
    $movieStatus = trim($_POST["movieStatus"] ?? "");

    $available = (
        isset($_POST["available"]) &&
        $_POST["available"] === "yes"
    ) ? 1 : 0;

    $error = "";

    $allowedGenres = [
        "Action",
        "Comedy",
        "Horror",
        "Romance",
        "Drama",
        "Thriller",
        "Science Fiction",
        "Animation"
    ];

    $allowedMovieTypes = ["2D", "3D"];

    $allowedStatuses = ["Now Showing", "Upcoming"];


    // Movie Name Validation
    if (strlen($movieName) < 2 || strlen($movieName) > 100) {

        $error = "Movie name must contain between 2 and 100 characters.";

    }

    // Genre Validation
    else if (!in_array($genre, $allowedGenres, true)) {

        $error = "Please select a valid genre.";

    }

    // Release Date Validation
    else if (
        $releaseDate !== "" &&
        !DateTime::createFromFormat("!Y-m-d", $releaseDate)
    ) {

        $error = "Please enter a valid release date.";

    }

    // Duration Validation
    else if (
        !ctype_digit($durationInput) ||
        (int) $durationInput < 1 ||
        (int) $durationInput > 500
    ) {

        $error = "Duration must be between 1 and 500 minutes.";

    }

    // Language Validation
    else if ($language === "" || strlen($language) > 50) {

        $error = "Enter a valid movie language.";

    }

    // Movie Type Validation
    else if (!in_array($movieType, $allowedMovieTypes, true)) {

        $error = "Please select 2D or 3D.";

    }

    // Movie Status Validation
    else if (!in_array($movieStatus, $allowedStatuses, true)) {

        $error = "Please select a movie status.";

    }

    // Poster Validation
    else if (
        !isset($_FILES["poster"]) ||
        $_FILES["poster"]["error"] !== UPLOAD_ERR_OK
    ) {

        $error = "Please select a movie poster.";

    }


    $posterFilename = "";
    $posterPath = "";


    // Validate Poster File
    if ($error === "") {

        $poster = $_FILES["poster"];

        if ($poster["size"] > 5 * 1024 * 1024) {

            $error = "Poster size must not exceed 5 MB.";

        }
        else {

            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($fileInfo, $poster["tmp_name"]);
            finfo_close($fileInfo);

            $allowedMimeTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp",
                "image/gif" => "gif"
            ];

            if (!isset($allowedMimeTypes[$mimeType])) {

                $error = "Only JPG, PNG, WEBP and GIF posters are allowed.";

            }
            else {

                $extension = $allowedMimeTypes[$mimeType];

                $posterFilename = "movie_" .
                    bin2hex(random_bytes(8)) . "." . $extension;

                $posterPath = __DIR__ .
                    "/../views/assets/images/posters/" .
                    $posterFilename;

            }

        }

    }


    // Insert Movie
    if ($error === "") {

        if (!move_uploaded_file($_FILES["poster"]["tmp_name"], $posterPath)) {

            $error = "Unable to upload movie poster.";

        }
        else {

            $duration = (int) $durationInput . " minutes";

            $staffId = (int) $_SESSION["staff_id"];

            if (
                addMovie(
                    $movieName,
                    $duration,
                    $posterFilename,
                    $movieStatus,
                    $staffId,
                    $genre,
                    $releaseDate !== "" ? $releaseDate : null,
                    $language,
                    $description,
                    $movieType,
                    $available
                )
            ) {

                $_SESSION["add_movie_success"] =
                    "Movie added successfully!";

                header("Location: addMovie.php");
                exit;

            }
            else {

                if (file_exists($posterPath)) {
                    unlink($posterPath);
                }

                $error = "Unable to add movie. Please try again.";

            }

        }

    }


    // Preserve Form Values
    $_SESSION["add_movie_error"] = $error;

    $_SESSION["add_movie_values"] = [
        "movieName" => $movieName,
        "genre" => $genre,
        "releaseDate" => $releaseDate,
        "duration" => $durationInput,
        "language" => $language,
        "description" => $description,
        "movieType" => $movieType,
        "movieStatus" => $movieStatus,
        "available" => $available
    ];

    header("Location: addMovie.php");
    exit;

}


// Load View
require_once __DIR__ . "/../views/staff/add_movie.php";

?>
