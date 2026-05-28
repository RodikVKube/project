<?php
declare(strict_types=1);

/**
 * Регистрация, авторизация (пользователи и админ), выход.
 */
final class AuthController
{
    public static function showRegister(): void
    {
        view('register', ['old' => [], 'errors' => []]);
    }

    public static function register(): void
    {
        $login    = trim($_POST['login'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $email    = trim($_POST['email'] ?? '');

        $v = new Validator();
        $v->login($login)->password($password)->fullName($fullName)->phone($phone)->email($email);

        // Уникальность логина проверяем, только если формат корректен.
        if (!isset($v->errors()['login']) && User::loginTaken($login)) {
            $v->fail('login', 'Такой логин уже занят');
        }

        $old = ['login' => $login, 'full_name' => $fullName, 'phone' => $phone, 'email' => $email];

        if (!$v->isValid()) {
            view('register', ['old' => $old, 'errors' => $v->errors()]);
            return;
        }

        $id = User::create($login, $password, $fullName, $phone, $email);
        Auth::login(User::find($id));
        flash('success', 'Пользователь создан. Добро пожаловать!');
        redirect('/requests');
    }

    public static function showLogin(): void
    {
        view('login', ['old' => [], 'errors' => []]);
    }

    public static function login(): void
    {
        $login    = trim($_POST['login'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        $errors = [];
        if ($login === '')    { $errors['login'] = 'Введите логин'; }
        if ($password === '') { $errors['password'] = 'Введите пароль'; }

        if ($errors === []) {
            // Сначала — попытка входа администратора.
            if (Auth::checkAdminCredentials($login, $password)) {
                Auth::loginAdmin();
                flash('success', 'Вход в панель администратора выполнен');
                redirect('/admin');
            }

            $user = User::authenticate($login, $password);
            if ($user !== null) {
                Auth::login($user);
                flash('success', 'Вы успешно вошли');
                redirect('/requests');
            }

            $errors['form'] = 'Неверный логин или пароль';
        }

        view('login', ['old' => ['login' => $login], 'errors' => $errors]);
    }

    public static function logout(): void
    {
        Auth::logout();
        Auth::start();
        flash('success', 'Вы вышли из системы');
        redirect('/login');
    }
}
