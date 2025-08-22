<?php
    $article = ["first post", "another post", "last post"];

    foreach($article as $art){
        echo $art, ", ";
    }

    // printing the index of each element
    echo "</br>";
    foreach($article as $index => $art){
        echo $index, "->", $art, ", ";
    }


    // loop on an associative array
    $article2 = [
        "first" => "ABhishek",
        "second" => "kumar"
    ];
    echo "</br>";
    foreach($article2 as $index=>$art){
        echo $index, "=>", $art, ", ";
    }
?>