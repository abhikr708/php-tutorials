<?php 
    echo "Printing the prime numbers from 1 to 100". "</br>";

    for($i=2; $i<=100; $i++){
        $flag = 1;
        for($j=2; $j<$i; $j++){
            if($i % $j==0){
                $flag = 2;
                break;
            }

            $prime = ($flag==1) ? $i: " ";
            // if($flag == 1){
            //     echo $i. " ";
            //     break;
            // }
            echo $prime . " ";
            break;
        }
    }
?>