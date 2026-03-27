<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Телефонна книга</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Телефонна книга</a>
        <div class="d-flex gap-2">
            <?php if (!empty($user)): ?>
                <span class="navbar-text text-white me-3">Ви увійшли як: <?= e($user['login']) ?></span>
                <form method="post" action="/logout">
                    <button class="btn btn-outline-light btn-sm">Вийти</button>
                </form>
            <?php else: ?>
                <a class="btn btn-outline-light btn-sm" href="/login">Вхід</a>
                <a class="btn btn-primary btn-sm" href="/register">Реєстрація</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container pb-5">
    <?= $content ?>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="/js/app.js"></script>
</body>
</html>
