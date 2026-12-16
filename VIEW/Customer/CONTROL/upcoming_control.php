
<?php

$movieError = "";
$movie = "";
$hasError = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $movie = isset($_POST["movie"])
        ? trim($_POST["movie"])
        : "";

    
    if (empty($movie)) {

        $movieError = "Please select a movie.";
        $hasError = 1;

    }

    elseif (!in_array($movie, array(
        "Space Adventure",
        "The Lost City",
        "Mystery Night"
    ))) {

        $movieError = "Invalid movie selection.";
        $hasError = 1;

    }

    
    if ($hasError == 0) {

        header("Location: ../time-slot.html?movie="
            . urlencode($movie));
        exit();

    }

}

?>
