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
            ORDER BY published_at";

    $result = mysqli_query($conn, $sql);

    if($result === false){
        echo mysqli_error($conn);
    }
    else{
        // $articles = mysqli_fetch_row($result); //it will fetch one row at a time
        // $articles = mysqli_fetch_all($result);
        $articles = mysqli_fetch_all($result, MYSQLI_ASSOC); // This will use column names from the databases as index

        // var_dump($articles);       
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles</title>
</head>
<body>
    <main>
        <?php if(empty($articles)):?>
            <p>No articles found.</p>
        <?php else: ?>
        <ul>
            <?php foreach($articles as $article): ?>
                <li>
                    <article>
                        <h2><?= $article['title']; ?></h2>
                        <p><?= $article['content']; ?></p>
                    </article>
                </li>

            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </main>
</body>
</html>