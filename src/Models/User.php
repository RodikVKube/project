<?php
declare(strict_types=1);

/**
 * Модель пользователя портала.
 */
final class User
{
    public function __construct(
        public int $id,
        public string $login,
        public string $fullName,
        public string $phone,
        public string $email,
    ) {}

    private static function fromRow(array $r): User
    {
        return new self(
            (int) $r['id'],
            $r['login'],
            $r['full_name'],
            $r['phone'],
            $r['email'],
        );
    }

    /** Существует ли пользователь с таким логином. */
    public static function loginTaken(string $login): bool
    {
        $row = Database::instance()->one(
            'SELECT 1 FROM users WHERE login = :l',
            ['l' => $login]
        );
        return $row !== null;
    }

    /** Создать пользователя. Возвращает его id. */
    public static function create(string $login, string $password, string $fullName, string $phone, string $email): int
    {
        $db = Database::instance();
        $db->run(
            'INSERT INTO users (login, password_hash, full_name, phone, email)
             VALUES (:login, :hash, :name, :phone, :email)',
            [
                'login' => $login,
                'hash'  => password_hash($password, PASSWORD_DEFAULT),
                'name'  => $fullName,
                'phone' => $phone,
                'email' => $email,
            ]
        );
        return $db->lastId();
    }

    /** Найти пользователя по логину + проверить пароль. null, если не совпало. */
    public static function authenticate(string $login, string $password): ?User
    {
        $row = Database::instance()->one(
            'SELECT * FROM users WHERE login = :l',
            ['l' => $login]
        );
        if ($row === null || !password_verify($password, $row['password_hash'])) {
            return null;
        }
        return self::fromRow($row);
    }

    public static function find(int $id): ?User
    {
        $row = Database::instance()->one('SELECT * FROM users WHERE id = :id', ['id' => $id]);
        return $row === null ? null : self::fromRow($row);
    }
}
