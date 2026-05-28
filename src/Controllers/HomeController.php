<?php
declare(strict_types=1);

/**
 * Главная страница портала со слайдером и описанием.
 */
final class HomeController
{
    public static function index(): void
    {
        view('home', ['user' => Auth::user(), 'isAdmin' => Auth::isAdmin()]);
    }
}
