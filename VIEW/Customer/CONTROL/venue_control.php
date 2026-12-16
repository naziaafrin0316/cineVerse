
<?php

$venueError = "";
$venue = "";
$hasError = 0;


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $venue = $_POST["venue"] ?? "";


    
    if (!is_string($venue)) {

        $venueError = "Invalid venue information.";
        $hasError = 1;

    }

    else {

        
        $venue = strtolower(trim($venue));

        
        $venue = str_replace(" ", "", $venue);


    
        if (strlen($venue) == 0) {

            $venueError = "Please select a cinema venue.";
            $hasError = 1;

        }

        else {

            
            $allowedVenues = array(

                "starcineplex" => "Star Cineplex",

                "blockbustercinemas" => "Blockbuster Cinemas",

                "cineplexchattogram" => "Cineplex Chattogram"

            );


            
            if (!array_key_exists($venue, $allowedVenues)) {

                $venueError = "Invalid cinema venue selected.";
                $hasError = 1;

            }
            else {

                
                $venue = $allowedVenues[$venue];

            }

        }

    }


    
    if ($hasError == 0) {

    header("Location: ../seats.html");
     exit();

        

    }

}

?>
