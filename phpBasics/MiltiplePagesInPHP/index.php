<?php require "db_conn.php" ?> 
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
                        <h2><a href="article.php?id=<?= $article['id'];?>"><?= $article['title']; ?></a></h2>
                        <p><?= $article['content']; ?></p>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </main>
</body>
</html>