<?php
/** @var array $rows */ /** @var int $total */ /** @var int $page */ /** @var int $totalPages */
/** @var string $status */ /** @var string $search */
$title = 'Панель администратора — Корочки.есть';

$badgeClass = [
    Config::STATUS_NEW         => 'badge-new',
    Config::STATUS_IN_PROGRESS => 'badge-prog',
    Config::STATUS_DONE        => 'badge-done',
];
// Сохраняем фильтры для ссылок пагинации
$qs = fn(int $p) => '?' . http_build_query(array_filter([
    'status' => $status, 'q' => $search, 'page' => $p,
]));
?>
<div class="section-head">
    <div>
        <h1>Заявки пользователей</h1>
        <p class="muted" style="margin:0">Всего найдено: <?= (int) $total ?></p>
    </div>
</div>

<form class="toolbar" action="/admin" method="get">
    <div class="field grow">
        <label for="q">Поиск</label>
        <input type="text" id="q" name="q" value="<?= e($search) ?>" placeholder="Логин, ФИО или курс">
    </div>
    <div class="field">
        <label for="status">Статус</label>
        <select id="status" name="status" onchange="this.form.submit()">
            <option value="">Все статусы</option>
            <?php foreach (Config::STATUSES as $st): ?>
                <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Применить</button>
    <?php if ($status !== '' || $search !== ''): ?>
        <a class="btn btn-ghost" href="/admin">Сбросить</a>
    <?php endif; ?>
</form>

<?php if (empty($rows)): ?>
    <div class="card empty">
        <p>Заявок по заданным условиям не найдено.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>№</th><th>Пользователь</th><th>Курс</th><th>Дата начала</th>
                    <th>Оплата</th><th>Статус</th><th>Изменить статус</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td>#<?= (int) $r['id'] ?></td>
                        <td>
                            <strong><?= e($r['full_name']) ?></strong><br>
                            <span class="muted"><?= e($r['login']) ?> · <?= e($r['phone']) ?></span>
                        </td>
                        <td><?= e($r['course_name']) ?></td>
                        <td><?= e($r['start_date']) ?></td>
                        <td><?= e(Config::PAYMENT_METHODS[$r['payment_method']] ?? $r['payment_method']) ?></td>
                        <td><span class="badge <?= $badgeClass[$r['status']] ?? '' ?>"><?= e($r['status']) ?></span></td>
                        <td>
                            <form class="status-form" action="/admin/status" method="post">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <input type="hidden" name="return_status" value="<?= e($status) ?>">
                                <input type="hidden" name="return_q" value="<?= e($search) ?>">
                                <input type="hidden" name="return_page" value="<?= (int) $page ?>">
                                <select name="status">
                                    <?php foreach (Config::STATUSES as $st): ?>
                                        <option value="<?= e($st) ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-primary btn-sm" type="submit">OK</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php if ($page > 1): ?>
                <a href="<?= e($qs($page - 1)) ?>">‹</a>
            <?php else: ?>
                <span class="disabled">‹</span>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $page): ?>
                    <span class="current"><?= $p ?></span>
                <?php else: ?>
                    <a href="<?= e($qs($p)) ?>"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="<?= e($qs($page + 1)) ?>">›</a>
            <?php else: ?>
                <span class="disabled">›</span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
