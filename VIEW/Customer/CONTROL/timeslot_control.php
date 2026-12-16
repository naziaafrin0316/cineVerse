
<?php

$timeError = "";
$time = "";
$hasError = 0;


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $time = isset($_POST["time"])
        ? trim($_POST["time"])
        : "";


    
    if (empty($time)) {

        $timeError = "Please select a time slot.";
        $hasError = 1;

    }


    elseif (!in_array($time, array(
        "10 AM",
        "1 PM",
        "4 PM",
        "7 PM"
    ))) {

        $timeError = "Invalid time slot selected.";
        $hasError = 1;

    }


    
    if ($hasError == 0) {

        header("Location: ../venue.html?time="
            . urlencode($time));

        exit();

    }

}

?>
