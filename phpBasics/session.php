<?php 
    session_start();

    // manage reset
    if(isset($_POST['reset'])){
        $_SESSION['count'] = 0;
    }
    if(isset($_POST['inc'])){
        $_SESSION['count']++;
    }
    if(isset($_POST['dec'])){
        $_SESSION['count']--;
    }
    var_dump($_SESSION['count']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method = 'POST'>
        <button name="inc">+</button>
        <button name="dec">-</button>
        <button id="reset" name="reset">Reset</button>
    </form>

</body>
</html>