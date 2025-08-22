<?php
    // function to get the length of the string
    function getLength($str){
        $length = 0;
        while(isset($str[$length])){
            $length++;
        }
        return $length;
    }
    // Write your own function to split by delimiter 
    function splitString($str, $delimiter){
        $result = [];
        $current = "";
        // find the length of the string
        $len = getLength($str);

        for($i=0; $i<$len; $i++){
            if($str[$i]===$delimiter){
                $result[] = $current;
                $current = "";
            }
            else{
                $current.=$str[$i];
            }
        }
        $result[] = $current;

        return $result;
    }

    $str = "scorpio,thar,bolero";
    $result = splitString($str, ",");
    var_dump($result);
?>