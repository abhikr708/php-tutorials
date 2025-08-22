<?php
include(__DIR__ . '/../config/headers.php');
include(__DIR__ . '/../config/db_conn.php');


$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {
    $query = "SELECT * FROM article";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    } else {
        echo json_encode(["message" => "No articles found"]);
    }
}

if($method == "POST"){
    $data = json_decode(file_get_contents("php://input"), true); // file_get_contents reads the json payload and json_decode converts teh result into php associative array
    
    if(!isset($data['id'], $data['title'], $data['content'], $data['published_at'])){
        echo json_encode(["error"=>"Missing required fields"]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO article (id, title, content, published_at) values(?, ?, ?, ?)");

    $stmt->bind_param("isss", $data['id'], $data['title'], $data['content'], $data['published_at']); //binding the variables inside the sql statement

    if($stmt->execute()){
        echo json_encode(["message"=>"Article addedd successfully"]);
    }else{
        echo json_encode(["error"=>"Failed to add article"]);
    }
}

if($method =="PUT"){
    $data = json_decode(file_get_contents("php://input"), true); // file_get_contents reads the json payload and json_decode converts teh result into php associative array
    
    if(!isset($data['id'], $data['title'], $data['content'], $data['published_at'])){
        echo json_encode(["error"=>"Missing required fields"]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE article SET title=?, content=?, published_at=? WHERE id=?");

    $stmt->bind_param("sssi", $data['title'], $data['content'], $data['published_at'], $data['id'],); //binding the variables inside the sql statement

    if($stmt->execute()){
        echo json_encode(["message"=>"Article updated successfully"]);
    }else{
        echo json_encode(["error"=>"Failed to update article"]);
    }
}

if($method=="DELETE"){

    $data = json_decode(file_get_contents("php://input"), true);
    if(!isset($data['id'])){
        json_encode(["error"=>"Missing article id"]);
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $data['id']);

    if($stmt->execute()){
        echo json_encode(["message"=>"Article deleted successfully"]);
    }else{
        echo json_encode(["error"=>"Failed to delete article"]);
    }
}



    