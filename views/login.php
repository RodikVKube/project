<?php
/** @var array $old */ /** @var array $errors */
$title = 'Вход — Корочки.есть';
$err = fn(string $f) => $errors[$f] ?? '';
$has = fn(string $f) => isset($errors[$f]) ? ' has-error' : '';
?>
<div class="card narrow">
    <h1>Вход</h1>
    <p class="muted">Введите логин и пароль зарегистрированного пользователя.</p>

    <?php if (!empty($errors['form'])): ?>
        <div class="form-error"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <form action="/login" method="post" data-validate novalidate>
        <div class="field<?= $has('login') ?>">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" value="<?= e($old['login'] ?? '') ?>" required autocomplete="username" data-novalidate-field>
            <div class="error-text"><?= e($err('login')) ?></div>
        </div>

        <div class="field<?= $has('password') ?>">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required autocomplete="current-password" data-novalidate-field>
            <div class="error-text"><?= e($err('password')) ?></div>
        </div>

        <div class="form-foot">
            <button class="btn btn-primary btn-block" type="submit">Войти</button>
        </div>
    </form>

    <p class="form-switch">Ещё не зарегистрированы? <a href="/register">Регистрация</a></p>
</div>
