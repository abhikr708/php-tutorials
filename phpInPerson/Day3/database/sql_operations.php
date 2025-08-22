<?php
    require "db_conn.php";

    $sql = "CREATE TABLE employee (emp_id int,name varchar(255),age varchar(255),city varchar(255));";
    $sql = "INSERT INTO employee values(1, 'abhishek', 22, 'Noida');";
    $sql = "SELECT * FROM employee";
    $statement = $pdo->query($sql); //calling
    $employees = $statement->fetchALL(); // fetching, this will provide an associative array


    // fetch only one record
    // $id = 1;
    // $name = 'abhishek';
    // $sql2 = "select * from employee where emp_id = :id and name = :name"; // query
    // $statement = $pdo->prepare($sql2); //prepare
    // $statement->execute([':id' => $id, ':name' => $name]); //execute
    // $member  = $statement->fetch();
    // print $member['emp_id'];
    
    foreach($employees as $emp){
        print $emp['name'] . "</br>";
        print $emp['emp_id'] . "</br>";
        print $emp['age'] . "</br>";
        print $emp['city'] . "</br>";
        print_r($emp);
    }
    // var_dump($statement);
    // echo "Table created successfully";
