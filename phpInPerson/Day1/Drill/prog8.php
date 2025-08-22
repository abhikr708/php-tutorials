<?php
    function charCount($str) {
        $i = 0;
        while (isset($str[$i])) {
        $i++;
        }
        return $i;
    }

    function reverseString($str){
        $len = charCount($str);
        $s = 0;
        while($s<$len){
            $temp = $str[$len-1];
            $str[$len-1] = $str[$s];
            $str[$s] = $temp;
            $s++;
            $len--;
        }
        return $str;
    }
    $input = "noon";
    $result = reverseString($input);
    echo $result . "</br>";
    if($result != $input){
        echo "Not a palindrome"."</br>";
    }
    else{
        echo "Palindrome"."</br?";
    }
    

?>