<?php
$arr = [1, 2, 3 , 4];
array_push($arr, 43);
print_r($arr);
echo "</br>";
print_r(array_slice($arr, 1, 2));

// merge two arrays
print "Merging arrays" . "</br>";
$arr1 = [3,4, 54, 33,54];
$arr2 = array_merge($arr, $arr1);
    print_r($arr2);

// pop element form array 
array_pop($arr);

// $data = ["name" => "abhishek", "role"=>"intern"];
// print(array_keys($data));
// print(array_values($data));

print "Printing the unique elements in array 2" . "</br>";

print_r(array_unique($arr2));


// splitting array
print "</br>Splitting array </br>";
print_r(array_slice($arr2, 2, 4));

// searching
// $key = array_search("one",["1"=>"one","2"=>"two"]);
$key = array_search(54,$arr2);
echo $key;

// in array
// print_r(54, $arr2);

$keys = ["name", "age"];
$values = ["Abhishek", 22];
$combined = array_combine($keys, $values);
print_r($combined);

// splice 
print "</br>"."Replacing something from the array"."</br>";
array_splice($arr2, 2, 3, ["hello", "there", "hii"]);
print_r($arr2);

