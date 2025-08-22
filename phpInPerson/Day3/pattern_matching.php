<?php
// A regular expression is a sequence of characters that forms a search pattern. When you search for data in a text, 
// you can use this search pattern to describe what you are searching for.
$str = "Welcome to W3Schools to";
$pattern = "/w3schools/i"; // / is delimiter here, w3schools is the pattern and i is a modifier which makes the 

echo preg_match($pattern, $str);

$pattern2 = "/to/i";
echo "</br>";
echo preg_match_all($pattern2, $str);
