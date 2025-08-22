<?php
    $counter = $_COOKIE['count'] ?? 0;
    $counter += 1;
    setcookie('count', $counter);
    setcookie('username', 'abhishek');
    print_r($_COOKIE);
    // magic constants -> predefined constants which changes their values depending on where they are used
    echo "Printing the directory of this file   " . __DIR__;
    // print "Page Count: ". $counter;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2> <?php print "Page Count:". $counter?></h2>
    <a href="page2.php">click me</a>
</body>
</html>