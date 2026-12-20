<?php

$movieId = filter_input(INPUT_GET, "movie_id", FILTER_VALIDATE_INT);

if (!$movieId || $movieId < 1) {
    header("Location: ../../controllers/customerNowShowing.php");
    exit;
}

header(
    "Location: ../../controllers/customerShowtimes.php?movie_id=" . $movieId
);

exit;

?>