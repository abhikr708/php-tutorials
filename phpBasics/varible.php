<?php
    // php is losely typed so no need to explicively declare the type of variable
    $message = "hello World!";
    $num = 123;
    $decimal = 12.34;

    // boolean variable
    $boolean = true;

    // null variable
    $user = null;

    // The var_dump() function dumps information about one or more variables. The information holds type and value of the variable(s).
    var_dump($message);
    var_dump($num);
    var_dump($decimal);
    // var_dump($boolean);
    // var_dump($user);
    var_dump($boolean, $user); // passing multiple variables at once in var_dump()


    // _____operators_____
    echo "</br> Operators in PHP </br>";
    $price = 4.3;
    $quantity = 4;
    var_dump($price*$quantity);


    // string concatanation using . operator
    echo "</br> String concatnation using . operator </br>";
    $str1 = "Hello";
    $str2 = "World!";

    var_dump($str1 . " " . $str2);


    // Type juggline 
    echo "</br> Type juggling in php</br>";
    $price = "150";
    $quantity = 4;
    $price = $price*$quantity; // price will be converted into integer, it is done automatically by the PHP, very strange behaviour, opposite to that in python
    var_dump($price); 
?>