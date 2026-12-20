
<?php

if (!isset($movies) || !isset($_SESSION["customer_id"])) {
    header("Location: ../../controllers/customerNowShowing.php");
    exit;
}

function customerMovieDate($date)
{
    if (empty($date) || $date === "0000-00-00") {
        return "Not specified";
    }

    $timestamp = strtotime($date);

    return $timestamp ? date("d F Y", $timestamp) : "Not specified";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?> - CineVerse</title>

    <link rel="stylesheet" href="<?php echo CINEVERSE_BASE_URL; ?>/views/css/style.css">

    <style>

        .movie-page-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .movie-page-heading h1 {
            color: #e50914;
        }

        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .movie-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .movie-poster {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
            background: #222;
        }

        .poster-placeholder {
            width: 100%;
            height: 300px;
            background: #222;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .movie-info {
            padding: 20px;
        }

        .movie-info h2 {
            color: #e50914;
            margin-top: 0;
        }

        .movie-info p {
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .movie-info .button {
            margin-top: 10px;
        }

        .empty-message {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 8px;
        }

        @media (max-width: 600px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

        }

    </style>

</head>

<body>

    <nav class="navbar">

        <div class="logo">CineVerse</div>

        <div class="nav-links">

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/views/customer/customer_dashboard.php">
                Dashboard
            </a>

            <a
                href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerNowShowing.php"
                class="active"
            >
                Now Showing
            </a>

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerUpcoming.php">
                Upcoming Movies
            </a>

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerPaymentHistory.php">
                Payment History
            </a>

        </div>

        <div class="user">

            Welcome,
            <?php echo htmlspecialchars($_SESSION["customer_name"] ?? "Customer"); ?>

            |

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerLogout.php">
                Logout
            </a>

        </div>

    </nav>


    <main class="main-content">

        <div class="movie-page-heading">

            <h1><?php echo htmlspecialchars($pageTitle); ?></h1>

            <p><?php echo htmlspecialchars($pageDescription); ?></p>

        </div>


        <?php if (empty($movies)) { ?>

            <div class="empty-message">

                <h2>No movies available right now.</h2>

                <p>Please check again later.</p>

            </div>

        <?php } else { ?>

            <div class="movie-grid">

                <?php foreach ($movies as $movie) { ?>

                    <div class="movie-card">

                        <?php if (!empty($movie["thumbnail"])) { ?>

                            <img
                                class="movie-poster"
                                src="<?php echo CINEVERSE_BASE_URL; ?>/views/assets/images/posters/<?php echo rawurlencode(basename($movie["thumbnail"])); ?>"
                                alt="<?php echo htmlspecialchars($movie["movie_name"]); ?> poster"
                                onerror="this.style.display='none';"
                            >

                        <?php } else { ?>

                            <div class="poster-placeholder">
                                No Poster Available
                            </div>

                        <?php } ?>


                        <div class="movie-info">

                            <h2>
                                <?php echo htmlspecialchars($movie["movie_name"]); ?>
                            </h2>

                            <p>
                                <strong>Genre:</strong>
                                <?php echo htmlspecialchars($movie["genre"] ?? "Not specified"); ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?php echo htmlspecialchars($movie["movie_duration"] ?? "Not specified"); ?>
                            </p>

                            <p>
                                <strong>Language:</strong>
                                <?php echo htmlspecialchars($movie["language"] ?? "Not specified"); ?>
                            </p>

                            <p>
                                <strong>Release Date:</strong>
                                <?php echo customerMovieDate($movie["release_date"] ?? ""); ?>
                            </p>

                            <?php if (!empty($movie["description"])) { ?>

                                <p>
                                    <?php echo nl2br(htmlspecialchars($movie["description"])); ?>
                                </p>

                            <?php } ?>


                            <a
                                class="button"
                                href="<?php echo CINEVERSE_BASE_URL; ?>/views/customer/time_slot.php?movie_id=<?php echo (int)$movie["movie_id"]; ?>"
                            >
                                Book Now
                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>

    </main>

</body>

</html>
