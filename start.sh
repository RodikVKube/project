#!/usr/bin/env bash
# Запуск портала «Корочки.есть»
set -e
cd "$(dirname "$0")"

# Инициализация БД с демо-данными при первом запуске
if [ ! -f database/korochki.sqlite ]; then
    echo "Первый запуск — создаю БД с демо-данными…"
    php database/init.php --seed
fi

echo "Сервер: http://localhost:8000"
php -S localhost:8000 -t public router.php
