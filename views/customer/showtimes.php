
<?php

if (
    !isset($_SESSION["customer_id"]) ||
    !isset($movie) ||
    !isset($showtimes)
) {
    header("Location: " . CINEVERSE_BASE_URL . "/views/login.html");
    exit;
}

function formatCustomerShowDate(string $date): string
{
    $timestamp = strtotime($date);

    return $timestamp ? date("l, d F Y", $timestamp) : "Date unavailable";
}


function formatCustomerShowTime(string $timeRange): string
{
    $parts = preg_split('/\s*-\s*/', trim($timeRange), 2);

    if (count($parts) !== 2) {
        return $timeRange;
    }

    $start = strtotime(trim($parts[0]));
    $end = strtotime(trim($parts[1]));

    if ($start === false || $end === false) {
        return $timeRange;
    }

    return date("h:i A", $start) . " - " . date("h:i A", $end);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Select Showtime - CineVerse</title>

    <link rel="stylesheet" href="<?php echo CINEVERSE_BASE_URL; ?>/views/css/style.css">

    <style>
        .page-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-heading h1 {
            color: #e50914;
        }

        .selected-movie {
            max-width: 800px;
            margin: 0 auto 30px;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .selected-movie img {
            width: 140px;
            height: 190px;
            object-fit: cover;
            border-radius: 5px;
            background: #222;
        }

        .selected-movie h2 {
            color: #e50914;
            margin-top: 0;
        }

        .showtime-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .showtime-option {
            display: block;
            padding: 20px;
            background: white;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
        }

        .showtime-option:hover {
            border-color: #e50914;
        }

        .showtime-option input {
            margin-right: 8px;
        }

        .showtime-option h3 {
            color: #e50914;
            margin-top: 10px;
        }

        .showtime-option p {
            line-height: 1.5;
            margin: 8px 0;
        }

        .showtime-option strong {
            color: #222;
        }

        .showtime-submit {
            display: block;
            width: 250px;
            max-width: 100%;
            margin: 30px auto;
            padding: 13px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .showtime-submit:hover {
            background: #b20710;
        }

        .empty-message {
            max-width: 700px;
            margin: 30px auto;
            padding: 30px;
            text-align: center;
            background: white;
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

            .selected-movie {
                flex-direction: column;
                text-align: center;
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

            <a href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerNowShowing.php">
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

        <div class="page-heading">

            <h1>Select Your Showtime</h1>

            <p>Choose your preferred date and showtime.</p>

        </div>

        <section class="selected-movie">

            <?php if (!empty($movie["thumbnail"])) { ?>

                <img
                    src="<?php echo CINEVERSE_BASE_URL; ?>/views/assets/images/posters/<?php echo rawurlencode(basename($movie["thumbnail"])); ?>"
                    alt="Movie poster"
                >

            <?php } ?>

            <div>

                <h2><?php echo htmlspecialchars($movie["movie_name"]); ?></h2>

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

            </div>

        </section>

        <?php if (empty($showtimes)) { ?>

            <div class="empty-message">

                <h2>No Upcoming Showtimes</h2>

                <p>
                    There are currently no available future showtimes
                    for this movie.
                </p>

                <a
                    class="button"
                    href="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerNowShowing.php"
                >
                    Back to Movies
                </a>

            </div>

        <?php } else { ?>

            <form
                method="POST"
                action="<?php echo CINEVERSE_BASE_URL; ?>/controllers/customerSelectShowtime.php"
            >

                <input
                    type="hidden"
                    name="movie_id"
                    value="<?php echo (int)$movie["movie_id"]; ?>"
                >

                <div class="showtime-grid">

                    <?php foreach ($showtimes as $showtime) { ?>

                        <label class="showtime-option">

                            <input
                                type="radio"
                                name="show_id"
                                value="<?php echo (int)$showtime["show_id"]; ?>"
                                required
                            >

                            <strong>
                                <?php echo formatCustomerShowDate($showtime["show_date"]); ?>
                            </strong>

                            <h3>
                                <?php echo htmlspecialchars(formatCustomerShowTime($showtime["show_time"])); ?>
                            </h3>

                            <p>
                                <strong>Venue:</strong>
                                <?php
                                echo htmlspecialchars(
                                    $showtime["venue_name"] ?? "Venue not assigned"
                                );
                                ?>
                            </p>

                            <p>
                                <strong>Hall:</strong>
                                <?php echo htmlspecialchars($showtime["hall_name"]); ?>
                            </p>

                            <?php if (!empty($showtime["venue_address"])) { ?>

                                <p>
                                    <strong>Address:</strong>
                                    <?php echo htmlspecialchars($showtime["venue_address"]); ?>
                                </p>

                            <?php } ?>

                            <p>
                                <strong>Ticket Price:</strong>
                                ৳<?php echo number_format((float)$showtime["ticket_price"], 2); ?>
                            </p>

                        </label>

                    <?php } ?>

                </div>

                <button type="submit" class="showtime-submit">
                    Continue to Select Seats
                </button>

            </form>

        <?php } ?>

    </main>

</body>

</html>
