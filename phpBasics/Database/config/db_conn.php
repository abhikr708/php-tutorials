<?php
    $hostname = "localhost:8111";
    $username = "root";
    $password = "";
    $database = "cms";

    $conn = mysqli_connect($hostname, $username, $password, $database);

    if(!$conn){
        die("Connection failed!". mysqli_connect_error());
    }
?>
<?php
// $hostname = "localhost";
// $username = 'root';
// $password = "";
// $port = "8111";
// $type = "mysql";
// $database = "cms"

// $dsn = "$type:host = $hostname; dbname=$database; port=$port;";

// try{
//     $conn = new PDO($dns, $username, $password);
// }catch(PDOException $e){
//     throw new PDOException($e->getMessage());
// }

// $hostname = "localhost:8111";
// $username = "root";
// $password = "";
// $database = "cms";

// $conn = new mysqli($hostname, $username, $password, $database);
// if($conn->connext_error){
//     die("Connection failed", $conn->connect_error);
// }
