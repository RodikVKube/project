<?php
/** @var User $user */ /** @var array $old */ /** @var array $errors */
$title = 'Новая заявка — Корочки.есть';
$err = fn(string $f) => $errors[$f] ?? '';
$has = fn(string $f) => isset($errors[$f]) ? ' has-error' : '';
$old += ['course_name' => '', 'start_date' => '', 'payment_method' => ''];
?>
<div class="card narrow">
    <h1>Новая заявка</h1>
    <p class="muted">Заполните заявку — она поступит администратору на рассмотрение.</p>

    <form action="/requests/new" method="post" data-validate novalidate>
        <div class="field<?= $has('course_name') ?>">
            <label for="course_name">Наименование курса</label>
            <select id="course_name" name="course_name" required>
                <option value="" <?= $old['course_name'] === '' ? 'selected' : '' ?> disabled>— выберите курс —</option>
                <?php foreach (Config::COURSES as $course): ?>
                    <option value="<?= e($course) ?>" <?= $old['course_name'] === $course ? 'selected' : '' ?>><?= e($course) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="error-text"><?= e($err('course_name')) ?></div>
        </div>

        <div class="field<?= $has('start_date') ?>">
            <label for="start_date">Желаемая дата начала <span class="hint">— ДД.ММ.ГГГГ</span></label>
            <input type="text" id="start_date" name="start_date" value="<?= e($old['start_date']) ?>" required data-date placeholder="01.09.2026" inputmode="numeric">
            <div class="error-text"><?= e($err('start_date')) ?></div>
        </div>

        <div class="field<?= $has('payment_method') ?>">
            <label>Способ оплаты</label>
            <div class="radio-row">
                <?php foreach (Config::PAYMENT_METHODS as $code => $label): ?>
                    <label class="radio">
                        <input type="radio" name="payment_method" value="<?= e($code) ?>" data-novalidate-field
                            <?= $old['payment_method'] === $code ? 'checked' : '' ?> required>
                        <span><?= e($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="error-text"><?= e($err('payment_method')) ?></div>
        </div>

        <div class="form-foot">
            <button class="btn btn-primary btn-block" type="submit">Отправить</button>
        </div>
    </form>
</div>
