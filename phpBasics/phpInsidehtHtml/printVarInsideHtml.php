<?php
    $name = "Abhi"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php inside html</title>
</head>
<body>
    <h1>Lorem, ipsum dolor.</h1>
    <p>Hello <?php echo $name; ?></p>
    <p>Hello <?= $name; ?></p>  <!-- Short echo tag, Shorter way to print something in php -->
</body>
</html>