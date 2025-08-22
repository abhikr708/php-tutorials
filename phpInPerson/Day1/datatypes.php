
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>
        <?php
        $mark = 67;
        $average_mark = 34.76;
        $boolean = TRUE;
        $name = "Abhishek";

        echo "Interger: ". $mark ."</br>";
        echo "Float: ". $average_mark."</br>";
        echo "Boolean: ". $boolean."</br>";
        echo "String: ". $name."</br>";

        // print the index in string
        print "Character at second index in name: ". $name[2]. "</br>";

        // typecasting in php
        $new_avg = (int)$average_mark;
        var_dump( "Average marks in interger: " . $new_avg. "</br>");

        var_dump("Converting string to interger", (int)$name. "</br>");

        ?>
    </h2>
</body>
</html>
