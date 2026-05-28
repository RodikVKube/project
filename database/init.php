<?php
declare(strict_types=1);

/**
 * Инициализация БД и демо-данные.
 * Запуск:  php database/init.php          — создать схему (если нет)
 *          php database/init.php --seed   — пересоздать БД и наполнить примерами
 */
require_once __DIR__ . '/../src/bootstrap.php';

$seed = in_array('--seed', $argv, true);

if ($seed && file_exists(Config::DB_PATH)) {
    unlink(Config::DB_PATH);
    echo "Старая БД удалена.\n";
}

$db = Database::instance();   // создаст файл и развернёт схему
echo "Схема БД готова: " . Config::DB_PATH . "\n";

if (!$seed) {
    return;
}

// --- Демо-пользователь ---
$uid = User::create('ivanov1', 'parol123', 'Иван Иванов Иванович', '8(900)123-45-67', 'ivanov@mail.ru');
echo "Создан пользователь: ivanov1 / parol123\n";

// Заявки в разных статусах для наглядной демонстрации
$r1 = Request::create($uid, Config::COURSES[0], '01.09.2026', 'cash');
$r2 = Request::create($uid, Config::COURSES[1], '15.09.2026', 'transfer');
$r3 = Request::create($uid, Config::COURSES[2], '10.06.2026', 'cash');

Request::updateStatus($r2, Config::STATUS_IN_PROGRESS);
Request::updateStatus($r3, Config::STATUS_DONE);   // по завершённой можно оставить отзыв

// Второй пользователь, чтобы в админке было нагляднее
$uid2 = User::create('petrov22', 'qwerty12', 'Пётр Петров Петрович', '8(911)765-43-21', 'petrov@mail.ru');
$r4 = Request::create($uid2, Config::COURSES[0], '20.10.2026', 'transfer');
$r5 = Request::create($uid2, Config::COURSES[2], '05.11.2026', 'cash');
Request::updateStatus($r4, Config::STATUS_DONE);
Review::create($r4, 5, 'Отличный курс, всё понятно и по делу!');

echo "Демо-данные добавлены.\n";
echo "Админ: Admin / KorokNET\n";
