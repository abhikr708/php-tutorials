<?php 
function my_callback($temp){
    return strlen($temp);
}

$nums = ["abhishek", "nikhil", "priyanka"];
$result = array_map("my_callback", $nums);
print_r($result);