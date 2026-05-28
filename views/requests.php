<?php
/** @var User $user */ /** @var array $requests */
$title = 'Мои заявки — Корочки.есть';

$badgeClass = [
    Config::STATUS_NEW         => 'badge-new',
    Config::STATUS_IN_PROGRESS => 'badge-prog',
    Config::STATUS_DONE        => 'badge-done',
];
?>
<div class="section-head">
    <div>
        <h1>Мои заявки</h1>
        <p class="muted" style="margin:0">Здравствуйте, <?= e($user->fullName) ?></p>
    </div>
    <a class="btn btn-primary" href="/requests/new">+ Новая заявка</a>
</div>

<?php if (empty($requests)): ?>
    <div class="card empty">
        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h6"/>
        </svg>
        <p>У вас пока нет заявок.<br>Оставьте первую — это займёт минуту.</p>
        <a class="btn btn-primary" href="/requests/new">Оставить заявку</a>
    </div>
<?php else: ?>
    <div class="req-grid">
        <?php foreach ($requests as $r): ?>
            <article class="req-card">
                <div class="req-top">
                    <div>
                        <div class="req-course"><?= e($r['course_name']) ?></div>
                        <div class="req-meta">
                            <span>Начало: <?= e($r['start_date']) ?></span>
                            <span>Оплата: <?= e(Config::PAYMENT_METHODS[$r['payment_method']] ?? $r['payment_method']) ?></span>
                            <span>Заявка №<?= (int) $r['id'] ?></span>
                        </div>
                    </div>
                    <span class="badge <?= $badgeClass[$r['status']] ?? '' ?>"><?= e($r['status']) ?></span>
                </div>

                <?php if ($r['status'] === Config::STATUS_DONE): ?>
                    <div class="review-box">
                        <?php if ($r['review_rating'] !== null): ?>
                            <div class="review-saved">
                                Ваш отзыв: <?= str_repeat('★', (int) $r['review_rating']) . str_repeat('☆', 5 - (int) $r['review_rating']) ?>
                            </div>
                            <p class="muted" style="margin:.4em 0 0"><?= e($r['review_body']) ?></p>
                        <?php else: ?>
                            <form action="/requests/review" method="post">
                                <input type="hidden" name="request_id" value="<?= (int) $r['id'] ?>">
                                <label style="font-size:.88rem;font-weight:600;display:block;margin-bottom:6px">Оставьте отзыв о качестве обучения</label>
                                <div class="stars">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" id="s<?= $r['id'] ?>_<?= $i ?>" name="rating" value="<?= $i ?>" required>
                                        <label for="s<?= $r['id'] ?>_<?= $i ?>" title="<?= $i ?>">★</label>
                                    <?php endfor; ?>
                                </div>
                                <div class="field" style="margin-top:10px">
                                    <textarea name="body" required placeholder="Поделитесь впечатлениями о курсе…"></textarea>
                                </div>
                                <button class="btn btn-primary btn-sm" type="submit">Отправить отзыв</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
