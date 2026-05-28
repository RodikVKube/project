<?php
declare(strict_types=1);

/**
 * Глобальные константы приложения.
 */
final class Config
{
    /** Путь к файлу БД SQLite. */
    public const DB_PATH = __DIR__ . '/../database/korochki.sqlite';

    /** Путь к SQL-схеме. */
    public const SCHEMA_PATH = __DIR__ . '/../database/schema.sql';

    /** Учётные данные администратора (по заданию). */
    public const ADMIN_LOGIN = 'Admin';
    public const ADMIN_PASSWORD = 'KorokNET';

    /** Справочник курсов (выпадающий список). */
    public const COURSES = [
        'Основы алгоритмизации и программирования',
        'Основы веб-дизайна',
        'Основы проектирования баз данных',
    ];

    /** Возможные статусы заявки. */
    public const STATUS_NEW = 'Новая';
    public const STATUS_IN_PROGRESS = 'Идет обучение';
    public const STATUS_DONE = 'Обучение завершено';

    public const STATUSES = [
        self::STATUS_NEW,
        self::STATUS_IN_PROGRESS,
        self::STATUS_DONE,
    ];

    /** Способы оплаты: код => подпись. */
    public const PAYMENT_METHODS = [
        'cash'     => 'Наличными',
        'transfer' => 'Переводом по номеру телефона',
    ];

    /** Сколько заявок на странице в админке (пагинация). */
    public const ADMIN_PER_PAGE = 5;
}
