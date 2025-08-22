<!-- this is how you can define constants in php -->
 <?php

     /*The define() function creates constants at runtime, meaning the constant is set when the PHP script runs. This allows for more flexibility in defining constants based on runtime conditions or variables. The const keyword defines constants at compile-time.*/
    define("MYCONST", "Abhishek");
    const HOSTNAME = "Localhost";

    echo MYCONST;
    echo "</br>";
    echo HOSTNAME;
    // echo "hello world";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?= MYCONST ?></h1>
    <h1><?= HOSTNAME ?></h1>
</body>
</html>