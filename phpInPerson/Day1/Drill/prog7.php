<?php
    function charCount($str) {
        $i = 0;
        while (isset($str[$i])) {
        $i++;
    }
    return $i;
    }

    $result = charCount("Abhishek");
    echo $result;

?>

