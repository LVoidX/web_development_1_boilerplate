<?php /** @var \App\ViewModels\ArticlesViewModel $vm */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vm->title) ?></title>
</head>
<body>
    <main class="container">
        <h1><?= htmlspecialchars($vm->title) ?></h1>

        <?php foreach ($vm->articles as $article): ?>
            <article>
                <header>
                    <h3><?= htmlspecialchars($article->title) ?></h3>
                    <small>
                        By <?= htmlspecialchars($article->author) ?>
                        on <?= htmlspecialchars($article->created_at ?? '') ?>
                    </small>
                </header>
                <p><?= nl2br(htmlspecialchars($article->content)) ?></p>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
