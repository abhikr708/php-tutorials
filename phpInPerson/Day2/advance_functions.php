<?php

    // anonymous funciton
    $greet = function($name){
        return "Hello, $name";
    };

    echo $greet("Abhishek");

    $prefix = "Mr. ";

    $greet2 = function($name) use ($prefix){
        return "Hello, $prefix $name";
    };

    echo "</br>". $greet("Abhi");

    // arrow function
    $my_func = fn($num) => $num+1;

    echo "</br>".$my_func(4);

    // variable function
    function myName($name){
        return $name;
    }

    $name = "myName"; // assigning the function name to variable
    echo "</br>". $name("abhishek"); // calling the function through the variable name rather than function name
    

    
