<?php
declare(strict_types=1);

/** Экранирование для вывода в HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Редирект на путь приложения. */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/** Установить флеш-сообщение (показывается тостом один раз). */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** Забрать и очистить флеш-сообщения. */
function takeFlash(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

/**
 * Отрисовать view внутри общего layout.
 * @param array<string,mixed> $data
 */
function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/../views/' . $template . '.php';

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    require __DIR__ . '/../views/layout.php';
}
