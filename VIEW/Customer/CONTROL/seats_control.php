
<?php

$seatError = "";
$seats = array();
$hasError = 0;


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $seats = $_POST["seat"] ?? array();


    
    if (!is_array($seats)) {

        $seatError = "Invalid seat selection.";
        $hasError = 1;

    }

    else {

        
        if (count($seats) == 0) {

            $seatError = "Please select at least one seat.";
            $hasError = 1;

        }

        else {

            
            $allowedSeats = array(
                "A1", "A2", "A3", "A4",
                "B1", "B2", "B3", "B4",
                "C1", "C2", "C4"
            );

            
            $invalidSeats = array_diff($seats, $allowedSeats);

            if (count($invalidSeats) > 0) {

                $seatError = "Invalid seat selected.";
                $hasError = 1;

            }

        }

    }


    
    if ($hasError == 0) {

        header("Location: ../payment.html");
        exit();

    }

}

?>
