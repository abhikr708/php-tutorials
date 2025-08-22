<?php
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $gender = $_POST["gender"];

    require "db_conn.php";
    // $sql = "CREATE TABLE users (first_name varchar(255), last_name varchar(255), email varchar(255),phone int(255), gender varchar(255));";
    // $statement = $pdo->query($sql);

    try{
        // if(!isset($_POST['first_name']) && !isset($_POST['last_name']) && !isset($_POST['email']) && !isset($_POST['phone']) && !isset($_POST['gender'])){
        if($email=='' || $first_name=='' || $last_name=='' || $phone=='' || $gender=='') {
            throw new Exception("Required fields are missing");
        }
        $sql = "INSERT INTO users (first_name, last_name, email, phone, gender) VALUES (:first_name, :last_name, :email, :phone, :gender)";

        $statement = $pdo->prepare($sql);
    
        $statement->bindParam(':first_name', $first_name);
        $statement->bindParam(':last_name', $last_name);
        $statement->bindParam(':email', $email);
        $statement->bindParam(':phone', $phone);
        $statement->bindParam(':gender', $gender);
    
        $statement->execute();
        echo "Record Saved Successfully";
    }catch(Exception $e){
        echo "\n Error while writing inside the database" . $e->getMessage(). "</br>";
    }
    finally{
        echo "\nCleanup activities will be done here";
    }
        






