<?php
/** @var array $old */ /** @var array $errors */
$title = 'Регистрация — Корочки.есть';
$err = fn(string $f) => $errors[$f] ?? '';
$has = fn(string $f) => isset($errors[$f]) ? ' has-error' : '';
?>
<div class="card narrow">
    <h1>Регистрация</h1>
    <p class="muted">Создайте аккаунт, чтобы оставлять заявки на обучение.</p>

    <form action="/register" method="post" data-validate novalidate>
        <div class="field<?= $has('login') ?>">
            <label for="login">Логин <span class="hint">— латиница и цифры, от 6 символов</span></label>
            <input type="text" id="login" name="login" value="<?= e($old['login'] ?? '') ?>" required autocomplete="username">
            <div class="error-text"><?= e($err('login')) ?></div>
        </div>

        <div class="field<?= $has('password') ?>">
            <label for="password">Пароль <span class="hint">— минимум 8 символов</span></label>
            <input type="password" id="password" name="password" required autocomplete="new-password">
            <div class="error-text"><?= e($err('password')) ?></div>
        </div>

        <div class="field<?= $has('full_name') ?>">
            <label for="full_name">ФИО <span class="hint">— кириллица и пробелы</span></label>
            <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name'] ?? '') ?>" required placeholder="Иванов Иван Иванович">
            <div class="error-text"><?= e($err('full_name')) ?></div>
        </div>

        <div class="field<?= $has('phone') ?>">
            <label for="phone">Телефон</label>
            <input type="tel" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" required data-phone placeholder="8(XXX)XXX-XX-XX">
            <div class="error-text"><?= e($err('phone')) ?></div>
        </div>

        <div class="field<?= $has('email') ?>">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required placeholder="mail@example.ru" autocomplete="email">
            <div class="error-text"><?= e($err('email')) ?></div>
        </div>

        <div class="form-foot">
            <button class="btn btn-primary btn-block" type="submit">Создать пользователя</button>
        </div>
    </form>

    <p class="form-switch">Уже есть аккаунт? <a href="/login">Войти</a></p>
</div>
