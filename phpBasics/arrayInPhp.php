<?php
    // Arrays in php can store heterogeneous data types

    // First way to declare an array
    $arr = ["first", "Second", "third", 7];

    // Another way to declare an array
    $arr2 = array("first", "second", "third", 3);
    // echo $arr;  // echo cannot be used to display an array, it will throw an error
    var_dump($arr, $arr2);



    // ______Associative array in php
    // Assign manual indices to array elements
    $arr3 = array(1=> "first", 3=> "second", "third");
    var_dump($arr3);

    // Associative array with string index
    $arr4 = array("first"=>"abhishek", "second"=>"kumar", 2002);
    var_dump($arr4);


    // creating a new array from already existing array and remove some element from it
    $newArray = array_diff($arr4, ["kumar"]);
    var_dump($newArray);
?>