<?php
    if($_SERVER["REQUEST_METHOD"]=='POST'){
        var_dump($_POST); 
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method = "POST">
        <label for="username"></label>
        <input type = "text" name="username">
        <br>
        <label for="password"></label>
        <input type = "password" name = "password">
        <button>Send </button>
    </form>

</body>
</html>