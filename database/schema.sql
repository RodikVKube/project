-- Портал «Корочки.есть» — схема БД (SQLite)
-- Минимально необходимый набор сущностей под функционал заявок на курсы ДПО.

PRAGMA foreign_keys = ON;

-- Пользователи портала
CREATE TABLE IF NOT EXISTS users (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    login         TEXT NOT NULL UNIQUE,          -- латиница и цифры, >= 6 символов
    password_hash TEXT NOT NULL,                 -- хеш пароля (>= 8 символов до хеширования)
    full_name     TEXT NOT NULL,                 -- ФИО, кириллица и пробелы
    phone         TEXT NOT NULL,                 -- формат 8(XXX)XXX-XX-XX
    email         TEXT NOT NULL,                 -- адрес электронной почты
    created_at    TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);

-- Заявки на обучение
CREATE TABLE IF NOT EXISTS requests (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id        INTEGER NOT NULL,
    course_name    TEXT NOT NULL,                -- наименование курса (из справочника)
    start_date     TEXT NOT NULL,               -- желаемая дата начала, формат ДД.ММ.ГГГГ
    payment_method TEXT NOT NULL,               -- 'cash' | 'transfer'
    status         TEXT NOT NULL DEFAULT 'Новая',-- 'Новая' | 'Идет обучение' | 'Обучение завершено'
    created_at     TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Отзывы о качестве образовательных услуг.
-- Оставить отзыв можно только по заявке со статусом «Обучение завершено».
CREATE TABLE IF NOT EXISTS reviews (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    request_id INTEGER NOT NULL UNIQUE,          -- один отзыв на заявку
    rating     INTEGER NOT NULL,                 -- оценка 1..5
    body       TEXT NOT NULL,                    -- текст отзыва
    created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_requests_user   ON requests(user_id);
CREATE INDEX IF NOT EXISTS idx_requests_status ON requests(status);
