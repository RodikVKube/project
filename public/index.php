<?php
declare(strict_types=1);

/**
 * Единая точка входа (front controller).
 */
require_once __DIR__ . '/../src/bootstrap.php';

$router = new Router();

// Главная страница со слайдером
$router->get('/', [HomeController::class, 'index']);

// Регистрация
$router->get('/register',  [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);

// Авторизация
$router->get('/login',  [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

// Заявки пользователя
$router->get('/requests',      [RequestController::class, 'index']);
$router->get('/requests/new',  [RequestController::class, 'showCreate']);
$router->post('/requests/new', [RequestController::class, 'create']);
$router->post('/requests/review', [RequestController::class, 'review']);

// Панель администратора
$router->get('/admin',         [AdminController::class, 'index']);
$router->post('/admin/status', [AdminController::class, 'updateStatus']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
