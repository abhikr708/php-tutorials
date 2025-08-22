<?php
    // filter
    $nums = [1, 2, 3, 4];
    $result = array_filter($nums, function($n){
       return $n%2==0;
    });
    print_r($result); 


    // map -> applies a function to each and every element inside an array
    $mapped = array_map(function($n){
        return $n*$n;
    }, $nums);
    print_r($mapped);


    // reduce