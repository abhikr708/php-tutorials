<?php
    // superglobal are predefined variables in php which that are always available in every scope
    echo $_SERVER['PHP_SELF'];
    foreach($_SERVER as $ser=>$val){
        echo $ser ." : ". $val. "</br>";
    }
    // var_dump($_SERVER);
