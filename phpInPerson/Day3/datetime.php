<?php 

    $current_date = date('Y-m-d H:i:s');
    echo "Current date: ". $current_date;

    // strtotime() function
    $start = strtotime('March 23 2003'); // this will basically return the epoch time
    echo "</br>"."Start time: ".date('l, d M Y', $start); // l is to display the day, like Monday
?>
<? "Testing new syntax"; ?>
