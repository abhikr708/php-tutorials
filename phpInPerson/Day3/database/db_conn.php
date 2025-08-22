<?php 
    // $hostname = "localhost:8111";
    // $username = "root";
    // $password = "";
    // $database = "testDB";

    // $conn = new mysqli($hostname, $username, $password, $database);
    // if($conn->connect_error){
    //     die("Connection error");
    // } 
    // echo "Connected Successfully";

    // _______________Connection using PDO-> can connect to 12 database systems including MySQL_________

    $type     = 'mysql';                 // Type of database
    $server   = 'localhost';             // Server the database is on
    $db       = 'testDB';             // Name of the database
    $port     = '8111';                      // Port is usually 8889 in MAMP and 3306 in XAMPP
    $charset  = 'utf8mb4';               // UTF-8 encoding using 4 bytes of data per character
    
    $username = 'root';         // Enter YOUR username here
    $password = '';         // Enter YOUR password here
    
    $options  = [                        // Options for how PDO works
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];                                                                  // Set PDO options
    
    // DO NOT CHANGE ANYTHING BENEATH THIS LINE
    $dsn = "$type:host=$server;dbname=$db;port=$port;charset=$charset"; // Create DSN
    try {                                                               // Try following code
        $pdo = new PDO($dsn, $username, $password, $options);           // Create PDO object
        // echo "Connection successfull";          
    } catch (PDOException $e) {                                         // If exception thrown
        throw new PDOException($e->getMessage(), $e->getCode());        // Re-throw exception
    }
 
?>
