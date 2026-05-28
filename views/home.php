<?php /** @var ?User $user */ /** @var bool $isAdmin */ ?>

<section class="slider" data-slider aria-label="Галерея курсов">
    <div class="slides">
        <div class="slide"><img src="/assets/img/slide-1.svg" alt="Онлайн-обучение"></div>
        <div class="slide"><img src="/assets/img/slide-2.svg" alt="Основы программирования"></div>
        <div class="slide"><img src="/assets/img/slide-3.svg" alt="Основы веб-дизайна"></div>
        <div class="slide"><img src="/assets/img/slide-4.svg" alt="Проектирование баз данных"></div>
    </div>
    <button class="slider-btn prev" type="button" aria-label="Назад">‹</button>
    <button class="slider-btn next" type="button" aria-label="Вперёд">›</button>
    <div class="slider-dots">
        <button class="dot" type="button" aria-label="Слайд 1"></button>
        <button class="dot" type="button" aria-label="Слайд 2"></button>
        <button class="dot" type="button" aria-label="Слайд 3"></button>
        <button class="dot" type="button" aria-label="Слайд 4"></button>
    </div>
</section>

<section class="hero">
    <h1>Запишитесь на курсы<br>дополнительного образования</h1>
    <p class="lead">Портал «Корочки.есть» — выберите программу, оставьте заявку
        и получите профессиональные навыки онлайн.</p>
    <div class="hero-actions">
        <?php if ($isAdmin): ?>
            <a class="btn btn-primary" href="/admin">Перейти в панель администратора</a>
        <?php elseif ($user !== null): ?>
            <a class="btn btn-primary" href="/requests/new">Оставить заявку</a>
            <a class="btn btn-ghost" href="/requests">Мои заявки</a>
        <?php else: ?>
            <a class="btn btn-primary" href="/register">Создать аккаунт</a>
            <a class="btn btn-ghost" href="/login">Войти</a>
        <?php endif; ?>
    </div>
</section>

<section class="features">
    <div class="feature">
        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M21 10v6"/><path d="M7 12v5c0 1 2.5 2 5 2s5-1 5-2v-5"/>
        </svg>
        <h3>Три программы</h3>
        <p>Программирование, веб-дизайн и проектирование баз данных.</p>
    </div>
    <div class="feature">
        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/>
        </svg>
        <h3>Удобные заявки</h3>
        <p>Выберите курс, дату начала и способ оплаты в пару кликов.</p>
    </div>
    <div class="feature">
        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 17.3l-6 3.2 1.2-6.7L2.4 9l6.8-1L12 2l2.8 6 6.8 1-4.8 4.8 1.2 6.7z"/>
        </svg>
        <h3>Отзывы</h3>
        <p>Оцените качество обучения после прохождения курса.</p>
    </div>
</section>
