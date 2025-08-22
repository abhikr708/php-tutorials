<?php 
    if($_SERVER['REQUEST_METHOD']=="POST"){
        var_dump($_POST);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Element</title>
</head>
<body>
    <h2>Inserting Elements into Database</h2>
    <form method="post">
        <div>
            <label for="title">Title:</label>
            <input type="text" id="title" placeholder="Enter the title">
        </div>
        <div>
            <label for="Content">Title:</label>
            <textarea id="Content" name="Content" row="4" cols="40" placeholder="Article content"></textarea>
        </div>
        <div>
            <label for="published_at">Published at:</label>
            <input type="datetime-local" id="published_at" name="poblished_at" placeholder="Published date">
        </div>
        <button>Send</button>
    </form>
</body>
</html>