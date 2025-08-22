<?php require "db_conn.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles</title>
</head>
<body>  
    <?php if($articles == null): ?>
        <p> No post available </p>
    <?php else: ?>
        <ul>
            <li>
                <article>
                        <h2><?=$articles['title'];?></h2>
                        <p><?=$articles['content'];?></p>
                </article>
            </li>
        </ul>
    
    <?php endif; ?>
</body>
</html>