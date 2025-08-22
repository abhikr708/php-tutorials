<?php
    // sort
    echo "</br>Sorting in ascending order</br>";
    $arr = [65, 3, 23, 54, 23];
    sort($arr);
    print_r($arr);

    // rsort -> sort in reverse order
    echo "</br>Sorting in descending order</br>";
    rsort($arr);
    print_r($arr);

    echo "</br>Sorting in according to keys</br>";
    $arr1 = ["name"=>"abhishek", "age"=>22, "role" => "intern"];
    ksort($arr1);
    print_r($arr1);

    echo "</br>Sorting in according to keys in descending order</br>";
    krsort($arr1);
    print_r($arr1);

    echo "</br>Sorting in according to values</br>";
    asort($arr1);
    print_r($arr1);

    echo "</br>Custom sort</br>";
    function my_sort($a, $b) {
        if ($a == $b) return 0;
        return ($a < $b) ? -1 : 1;
    }
    $a = array(4, 2, 8, 6);
    usort($a, "my_sort");

    foreach($a as $key => $value) {
        echo "[" . $key . "] => " . $value;
        echo "<br>";
    }
