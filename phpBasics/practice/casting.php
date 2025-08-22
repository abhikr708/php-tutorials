<?php
// this is how typecasting is done in php
$c = 45.8;
$new = (int)$c;
var_dump($c);
echo "<br>";
var_dump($new);

// cast to null
$new = (unset)$new;
var_dump($new);

?>