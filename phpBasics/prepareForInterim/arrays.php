<?php
    $arr1 = array("First", 2, "Third");
    $arr2 = ["Abhishek", "Nikhil", "Jatin"]; 
    $combined_arr = array_combine($arr1, $arr2); // array combine function is used to create an associative array by taking the keys 
    print_r($combined_arr); // first array and the values from the second array, if number of arguments are different they it will throw an error

    echo "\n Size of arr1 : ". count($arr1);
    $merged_arr = array_merge($arr1, $arr2); // will merge array1 and arr2
    print_r($merged_arr);

    print_r(array_slice($arr1, 1, count($arr1)));
    
    $imploded_array = implode('_', $combined_arr);
    echo "\nprinting the imploded array". $imploded_array;
    echo "</br>";

    // exploding into string 
    $explode_string = explode('_', $imploded_array);
    echo "Printing the exploded string: ". $explode_string;

    