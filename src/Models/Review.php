<?php
declare(strict_types=1);

/**
 * Модель отзыва о качестве образовательных услуг.
 */
final class Review
{
    /** Создать отзыв по завершённой заявке. */
    public static function create(int $requestId, int $rating, string $body): void
    {
        Database::instance()->run(
            'INSERT INTO reviews (request_id, rating, body) VALUES (:rid, :rating, :body)',
            ['rid' => $requestId, 'rating' => $rating, 'body' => $body]
        );
    }

    public static function existsForRequest(int $requestId): bool
    {
        return Database::instance()->one(
            'SELECT 1 FROM reviews WHERE request_id = :rid',
            ['rid' => $requestId]
        ) !== null;
    }
}
