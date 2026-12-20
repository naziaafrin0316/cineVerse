
<?php

require_once __DIR__ . "/dbConnect.php";


// Display and Search Movies
function getMovieList($searchTerm = "")
{
    global $conn;

    $sql = "SELECT movie_id, movie_name, movie_duration,
                   thumbnail, movie_status, genre, release_date,
                   language, description, movie_type, available
            FROM movie
            WHERE movie_name LIKE ? OR genre LIKE ?
            ORDER BY movie_id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return [];
    }

    $search = "%" . $searchTerm . "%";

    mysqli_stmt_bind_param($stmt, "ss", $search, $search);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $movieList = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $movieList[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $movieList;
}


// Get One Movie
function getMovieById($movieId)
{
    global $conn;

    $sql = "SELECT *
            FROM movie
            WHERE movie_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $movieId);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $movie = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $movie;
}


// Add Movie
function addMovie(
    $movieName,
    $duration,
    $thumbnail,
    $movieStatus,
    $staffId,
    $genre,
    $releaseDate,
    $language,
    $description,
    $movieType,
    $available
) {
    global $conn;

    $sql = "INSERT INTO movie
            (
                movie_name,
                movie_duration,
                thumbnail,
                movie_status,
                staff_id,
                genre,
                release_date,
                language,
                description,
                movie_type,
                available
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssisssssi",
        $movieName,
        $duration,
        $thumbnail,
        $movieStatus,
        $staffId,
        $genre,
        $releaseDate,
        $language,
        $description,
        $movieType,
        $available
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}


// Update Movie
function updateMovie(
    $movieId,
    $movieName,
    $duration,
    $genre,
    $releaseDate,
    $language,
    $description,
    $movieType,
    $movieStatus,
    $available
) {
    global $conn;

    $sql = "UPDATE movie
            SET movie_name = ?,
                movie_duration = ?,
                genre = ?,
                release_date = ?,
                language = ?,
                description = ?,
                movie_type = ?,
                movie_status = ?,
                available = ?
            WHERE movie_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssii",
        $movieName,
        $duration,
        $genre,
        $releaseDate,
        $language,
        $description,
        $movieType,
        $movieStatus,
        $available,
        $movieId
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}


// Check Whether Movie Has Existing Showtimes
function movieHasShowtimes($movieId)
{
    global $conn;

    $sql = "SELECT show_id
            FROM movie_show
            WHERE movie_id = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return true;
    }

    mysqli_stmt_bind_param($stmt, "i", $movieId);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $hasShowtimes = mysqli_num_rows($result) > 0;

    mysqli_stmt_close($stmt);

    return $hasShowtimes;
}


// Delete Movie
function deleteMovie($movieId)
{
    global $conn;

    // Prevent deletion if the movie has showtimes
    if (movieHasShowtimes($movieId)) {
        return false;
    }

    $sql = "DELETE FROM movie
            WHERE movie_id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $movieId);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

?>
