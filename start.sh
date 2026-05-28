#!/usr/bin/env bash
# Запуск портала «Корочки.есть»
set -e
cd "$(dirname "$0")"

# Если SQLite-расширения не включены в php.ini — подгружаем их на лету.
PHP="php"
if ! php -m 2>/dev/null | grep -qi pdo_sqlite; then
    PHP="php -d extension=pdo_sqlite -d extension=sqlite3"
fi

# Инициализация БД с демо-данными при первом запуске
if [ ! -f database/korochki.sqlite ]; then
    echo "Первый запуск — создаю БД с демо-данными…"
    $PHP database/init.php --seed
fi

echo "Сервер: http://localhost:8000"
$PHP -S localhost:8000 -t public router.php
