<?php
    session_start();
    $counter = $_SESSION['count'] ?? 0;
    $counter = $counter +1;
    $_SESSION['count'] = $counter;

    // $_SESSION['username'] = "Abhishek";
    // echo 'Printing the $_SESSION' . '</br>';
    // print_r($_SESSION);
    // print_r("Username: ".$_SESSION['username']. "</br>");

    $message = "Page view: ". $counter;
    print $message;


    