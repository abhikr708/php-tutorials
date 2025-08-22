<?php
    $hostname = "localhost:8111";
    $username = "root";
    $password = "";
    $database = "cms";

    $conn = mysqli_connect($hostname, $username, $password, $database);

    if($conn->connect_error){
        die("Connection failed!". $conn->connect_error);
    }
    echo "Connection established!";

    // Writing a query to get data
    $sql = "SELECT * FROM article 
            WHERE id =" .$_GET['id'];

    $result = mysqli_query($conn, $sql);
    // $result = mysqli_fetch_assoc($sql);

    if($result === false){
        echo mysqli_error($conn);
    }
    else{
        // $articles = mysqli_fetch_row($result); //it will fetch one row at a time
        // $articles = mysqli_fetch_all($result);
        $articles = mysqli_fetch_assoc($result); // This will use column names from the databases as index

        // var_dump($articles);    
    }   
?>