<?php
    echo "Printing the even numbers: "."</br>";
    for($i = 0; $i<=10; $i++){
        if($i%2==0){
            echo $i. " ";
        }
    }
    echo "</br>";
    echo "Printing the odd numbers: "."</br>";
    for($i = 0; $i<=10; $i++){
        if($i%2!=0){
            echo $i. " ";
        }
    }
?>