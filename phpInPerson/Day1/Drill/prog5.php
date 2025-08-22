<?php
    $row = 5;
    for($i=1; $i<=$row; $i++){
        // print the spaces
        for($j=1; $j<=$row-$i; $j++){
            echo "&nbsp"."&nbsp"; //&nbsp is non-breaking space
        }
        // print the stars
        for($j=1; $j<=(2*$i)-1; $j++){
            echo "*";
        }
        echo "</br>";
    }

?>