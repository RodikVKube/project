/* ============================================================
   «Корочки.есть» — клиентская логика
   ============================================================ */
(function () {
    'use strict';

    /* ---------- Тосты: автоскрытие ---------- */
    function initToasts() {
        document.querySelectorAll('.toast').forEach(function (t, i) {
            setTimeout(function () {
                t.classList.add('hide');
                t.addEventListener('animationend', function () { t.remove(); });
            }, 3500 + i * 300);
        });
    }

    /* ---------- Слайдер: авто 3с, вперёд/назад, точки ---------- */
    function initSlider() {
        var slider = document.querySelector('[data-slider]');
        if (!slider) return;

        var track = slider.querySelector('.slides');
        var slides = slider.querySelectorAll('.slide');
        var dots = slider.querySelectorAll('.dot');
        var prev = slider.querySelector('.prev');
        var next = slider.querySelector('.next');
        var index = 0;
        var timer = null;
        var DELAY = 3000;

        function go(i) {
            index = (i + slides.length) % slides.length;
            track.style.transform = 'translateX(' + (-index * 100) + '%)';
            dots.forEach(function (d, di) { d.classList.toggle('active', di === index); });
        }
        function nextSlide() { go(index + 1); }
        function start() { timer = setInterval(nextSlide, DELAY); }
        function reset() { clearInterval(timer); start(); }

        if (next) next.addEventListener('click', function () { nextSlide(); reset(); });
        if (prev) prev.addEventListener('click', function () { go(index - 1); reset(); });
        dots.forEach(function (d, di) { d.addEventListener('click', function () { go(di); reset(); }); });

        // Пауза при наведении — мелкий UX-штрих
        slider.addEventListener('mouseenter', function () { clearInterval(timer); });
        slider.addEventListener('mouseleave', start);

        go(0);
        start();
    }

    /* ---------- Маска телефона 8(XXX)XXX-XX-XX ---------- */
    function initPhoneMask() {
        document.querySelectorAll('[data-phone]').forEach(function (input) {
            input.addEventListener('input', function () {
                var d = input.value.replace(/\D/g, '');
                if (d.length && d[0] !== '8') d = '8' + d;     // ведущая 8
                d = d.slice(0, 11);
                var out = '';
                if (d.length > 0) out = '8';
                if (d.length > 1) out += '(' + d.slice(1, 4);
                if (d.length >= 4) out += ')';
                if (d.length >= 4) out += d.slice(4, 7);
                if (d.length >= 7) out += '-' + d.slice(7, 9);
                if (d.length >= 9) out += '-' + d.slice(9, 11);
                input.value = out;
            });
        });
    }

    /* ---------- Маска даты ДД.ММ.ГГГГ ---------- */
    function initDateMask() {
        document.querySelectorAll('[data-date]').forEach(function (input) {
            input.addEventListener('input', function () {
                var d = input.value.replace(/\D/g, '').slice(0, 8);
                var out = d.slice(0, 2);
                if (d.length >= 3) out += '.' + d.slice(2, 4);
                if (d.length >= 5) out += '.' + d.slice(4, 8);
                input.value = out;
            });
        });
    }

    /* ---------- Клиентская валидация форм ---------- */
    var RULES = {
        login:     { re: /^[A-Za-z0-9]{6,}$/,                 msg: 'Логин: латиница и цифры, минимум 6 символов' },
        password:  { test: function (v) { return v.length >= 8; }, msg: 'Пароль: минимум 8 символов' },
        full_name: { re: /^[А-Яа-яЁё]+(?:\s+[А-Яа-яЁё]+)+$/,  msg: 'ФИО: только кириллица и пробелы (минимум два слова)' },
        phone:     { re: /^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/,     msg: 'Телефон в формате 8(XXX)XXX-XX-XX' },
        email:     { re: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,        msg: 'Некорректный адрес электронной почты' },
        start_date:{ re: /^\d{2}\.\d{2}\.\d{4}$/,             msg: 'Дата в формате ДД.ММ.ГГГГ' }
    };

    function setError(field, message) {
        var wrap = field.closest('.field');
        if (!wrap) return;
        var box = wrap.querySelector('.error-text');
        if (message) {
            wrap.classList.add('has-error');
            if (box) box.textContent = message;
        } else {
            wrap.classList.remove('has-error');
            if (box) box.textContent = '';
        }
    }

    function validateField(field) {
        if (field.dataset.novalidateField !== undefined) return true;
        var rule = RULES[field.name];
        var v = field.value.trim();

        if (field.hasAttribute('required') && v === '') {
            setError(field, 'Заполните это поле');
            return false;
        }
        if (rule && v !== '') {
            var ok = rule.re ? rule.re.test(v) : rule.test(v);
            if (!ok) { setError(field, rule.msg); return false; }
        }
        if (field.tagName === 'SELECT' && field.hasAttribute('required') && v === '') {
            setError(field, 'Выберите значение'); return false;
        }
        setError(field, '');
        return true;
    }

    function initValidation() {
        document.querySelectorAll('form[data-validate]').forEach(function (form) {
            var fields = form.querySelectorAll('input, select, textarea');

            fields.forEach(function (f) {
                f.addEventListener('blur', function () { validateField(f); });
                f.addEventListener('input', function () {
                    if (f.closest('.field') && f.closest('.field').classList.contains('has-error')) {
                        validateField(f);
                    }
                });
            });

            form.addEventListener('submit', function (ev) {
                var ok = true;
                fields.forEach(function (f) {
                    if (f.type === 'submit' || f.type === 'hidden') return;
                    if (!validateField(f)) ok = false;
                });
                if (!ok) {
                    ev.preventDefault();
                    var first = form.querySelector('.has-error input, .has-error select, .has-error textarea');
                    if (first) first.focus();
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initToasts();
        initSlider();
        initPhoneMask();
        initDateMask();
        initValidation();
    });
})();
