<?php
declare(strict_types=1);

/**
 * Сессионная авторизация: обычные пользователи и администратор.
 */
final class Auth
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    // --- Пользователь ---

    public static function login(User $user): void
    {
        $_SESSION['user_id'] = $user->id;
    }

    public static function userId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function user(): ?User
    {
        $id = self::userId();
        return $id === null ? null : User::find($id);
    }

    public static function check(): bool
    {
        return self::userId() !== null;
    }

    // --- Администратор ---

    public static function loginAdmin(): void
    {
        $_SESSION['is_admin'] = true;
    }

    public static function isAdmin(): bool
    {
        return !empty($_SESSION['is_admin']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /** Проверка учётных данных администратора. */
    public static function checkAdminCredentials(string $login, string $password): bool
    {
        return hash_equals(Config::ADMIN_LOGIN, $login)
            && hash_equals(Config::ADMIN_PASSWORD, $password);
    }
}
