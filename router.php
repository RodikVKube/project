<?php
/**
 * Роутер для встроенного сервера PHP.
 * Запуск:  php -S localhost:8000 -t public router.php
 *
 * docroot = public/, поэтому `return false` отдаёт статику оттуда же.
 * Всё остальное направляется во front controller.
 */
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . '/public' . $uri;

if ($uri !== '/' && is_file($file)) {
    return false; // пусть встроенный сервер отдаёт файл сам
}

require __DIR__ . '/public/index.php';
