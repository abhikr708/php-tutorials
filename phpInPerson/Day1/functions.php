<?php
function isPrime($num) {
    if ($num <= 1) {
        return "$num is not a prime number";
    }

    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            return "$num is not a prime number";
        }
    }

    return "$num is a prime number";
}

echo isPrime(31);

?>

<?php 
    // default paramters in functino
    function sum($carry=4, $num){
        return $carry+$num;
    }

    echo sum(6);
?>

<!-- func_get_args() is used to accept variable number of arguments in a function -->
<!-- type hints: Type hinting is a concept that provides hints to function for the expected data type of argum -->
<!-- default parameters -->
<!-- named parameters -->
<!-- strict type -->