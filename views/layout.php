<?php
/** @var string $content — отрисованное содержимое страницы */
/** @var string $title   — заголовок (необязательно) */
$user    = Auth::user();
$isAdmin = Auth::isAdmin();
$flashes = takeFlash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Корочки.есть') ?></title>
    <link rel="preconnect" href="">
    <link rel="icon" href="/assets/img/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/">
            <img src="/assets/img/logo.svg" alt="" width="28" height="28">
            <span>Корочки<span class="brand-dot">.</span>есть</span>
        </a>
        <nav class="nav">
            <?php if ($isAdmin): ?>
                <a href="/admin">Панель администратора</a>
                <form action="/logout" method="post" class="inline-form">
                    <button class="btn btn-ghost" type="submit">Выйти</button>
                </form>
            <?php elseif ($user !== null): ?>
                <a href="/requests">Мои заявки</a>
                <a href="/requests/new">Новая заявка</a>
                <span class="nav-user" title="<?= e($user->fullName) ?>"><?= e($user->login) ?></span>
                <form action="/logout" method="post" class="inline-form">
                    <button class="btn btn-ghost" type="submit">Выйти</button>
                </form>
            <?php else: ?>
                <a href="/login">Вход</a>
                <a class="btn btn-primary" href="/register">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container page">
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <span>© <?= date('Y') ?> «Корочки.есть» — портал онлайн-курсов ДПО</span>
    </div>
</footer>

<!-- Тосты (всплывающие сообщения) -->
<div class="toasts" id="toasts">
    <?php foreach ($flashes as $f): ?>
        <div class="toast toast-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
</div>

<script src="/assets/js/app.js" defer></script>
</body>
</html>
