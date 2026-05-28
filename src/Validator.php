<?php
declare(strict_types=1);

/**
 * Серверная валидация полей форм.
 * Накапливает ошибки по именам полей: ['login' => 'текст ошибки', ...].
 */
final class Validator
{
    /** @var array<string,string> */
    private array $errors = [];

    /** @return array<string,string> */
    public function errors(): array
    {
        return $this->errors;
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    public function fail(string $field, string $message): void
    {
        // Сохраняем только первую ошибку по полю.
        $this->errors[$field] ??= $message;
    }

    /** Логин: латиница и цифры, не менее 6 символов. */
    public function login(string $value): self
    {
        $value = trim($value);
        if ($value === '') {
            $this->fail('login', 'Введите логин');
        } elseif (!preg_match('/^[A-Za-z0-9]{6,}$/', $value)) {
            $this->fail('login', 'Логин: латиница и цифры, минимум 6 символов');
        }
        return $this;
    }

    /** Пароль: минимум 8 символов. */
    public function password(string $value): self
    {
        if ($value === '') {
            $this->fail('password', 'Введите пароль');
        } elseif (mb_strlen($value) < 8) {
            $this->fail('password', 'Пароль: минимум 8 символов');
        }
        return $this;
    }

    /** ФИО: символы кириллицы и пробелы. */
    public function fullName(string $value): self
    {
        $value = trim($value);
        if ($value === '') {
            $this->fail('full_name', 'Введите ФИО');
        } elseif (!preg_match('/^[А-Яа-яЁё]+(?:\s+[А-Яа-яЁё]+)+$/u', $value)) {
            $this->fail('full_name', 'ФИО: только кириллица и пробелы (минимум два слова)');
        }
        return $this;
    }

    /** Телефон: формат 8(XXX)XXX-XX-XX. */
    public function phone(string $value): self
    {
        $value = trim($value);
        if ($value === '') {
            $this->fail('phone', 'Введите телефон');
        } elseif (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $value)) {
            $this->fail('phone', 'Телефон в формате 8(XXX)XXX-XX-XX');
        }
        return $this;
    }

    /** Email: формат электронной почты. */
    public function email(string $value): self
    {
        $value = trim($value);
        if ($value === '') {
            $this->fail('email', 'Введите e-mail');
        } elseif (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->fail('email', 'Некорректный адрес электронной почты');
        }
        return $this;
    }

    /** Дата в формате ДД.ММ.ГГГГ и существующая в календаре. */
    public function date(string $value): self
    {
        $value = trim($value);
        if ($value === '') {
            $this->fail('start_date', 'Укажите дату начала');
        } elseif (!preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $value, $m)) {
            $this->fail('start_date', 'Дата в формате ДД.ММ.ГГГГ');
        } elseif (!checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
            $this->fail('start_date', 'Такой даты не существует');
        }
        return $this;
    }

    /** Значение должно входить в список допустимых. */
    public function inList(string $field, string $value, array $allowed, string $message): self
    {
        if (!in_array($value, $allowed, true)) {
            $this->fail($field, $message);
        }
        return $this;
    }
}
