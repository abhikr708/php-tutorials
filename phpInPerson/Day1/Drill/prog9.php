<?php
    // program to find how many times a character appears in a string
    function countChar($str, $char){
        $i=0;
        $count=0;
        while(isset($str[$i])){
            if($str[$i]==$char){
                $count++;
            }
            $i++;
        }
        return $count;
    }

    $result = countChar("hellllllo", "l");
    echo $result;
?>