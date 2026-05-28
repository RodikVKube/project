<?php
declare(strict_types=1);

/**
 * Модель заявки на обучение.
 */
final class Request
{
    /** Создать заявку (статус по умолчанию — «Новая»). */
    public static function create(int $userId, string $course, string $startDate, string $payment): int
    {
        $db = Database::instance();
        $db->run(
            'INSERT INTO requests (user_id, course_name, start_date, payment_method, status)
             VALUES (:uid, :course, :date, :pay, :status)',
            [
                'uid'    => $userId,
                'course' => $course,
                'date'   => $startDate,
                'pay'    => $payment,
                'status' => Config::STATUS_NEW,
            ]
        );
        return $db->lastId();
    }

    /** Заявки пользователя вместе с прикреплённым отзывом (если есть). */
    public static function forUser(int $userId): array
    {
        return Database::instance()->all(
            'SELECT r.*, rv.rating AS review_rating, rv.body AS review_body
             FROM requests r
             LEFT JOIN reviews rv ON rv.request_id = r.id
             WHERE r.user_id = :uid
             ORDER BY r.id DESC',
            ['uid' => $userId]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::instance()->one('SELECT * FROM requests WHERE id = :id', ['id' => $id]);
    }

    /**
     * Список заявок для админки с фильтрами и пагинацией.
     * @return array{rows: array, total: int}
     */
    public static function adminList(?string $status, string $search, int $page, int $perPage): array
    {
        $where = [];
        $params = [];

        if ($status !== null && $status !== '') {
            $where[] = 'r.status = :status';
            $params['status'] = $status;
        }
        if ($search !== '') {
            $where[] = '(u.login LIKE :s OR u.full_name LIKE :s OR r.course_name LIKE :s)';
            $params['s'] = '%' . $search . '%';
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $db = Database::instance();
        $total = (int) $db->one(
            "SELECT COUNT(*) AS c FROM requests r JOIN users u ON u.id = r.user_id $whereSql",
            $params
        )['c'];

        $offset = max(0, ($page - 1) * $perPage);
        $rows = $db->all(
            "SELECT r.*, u.login, u.full_name, u.phone, u.email
             FROM requests r JOIN users u ON u.id = r.user_id
             $whereSql
             ORDER BY r.id DESC
             LIMIT $perPage OFFSET $offset",
            $params
        );

        return ['rows' => $rows, 'total' => $total];
    }

    /** Сменить статус заявки. */
    public static function updateStatus(int $id, string $status): void
    {
        Database::instance()->run(
            'UPDATE requests SET status = :s WHERE id = :id',
            ['s' => $status, 'id' => $id]
        );
    }
}
