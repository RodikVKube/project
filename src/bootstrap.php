<?php
declare(strict_types=1);

/**
 * Точка инициализации приложения: автозагрузка классов, сессия, хелперы.
 */

mb_internal_encoding('UTF-8');

// Простая автозагрузка по имени класса (без Composer — работает офлайн).
spl_autoload_register(function (string $class): void {
    foreach (['/', '/Models/', '/Controllers/'] as $dir) {
        $file = __DIR__ . $dir . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/Config.php';
require_once __DIR__ . '/helpers.php';

Auth::start();
