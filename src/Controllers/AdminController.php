<?php
declare(strict_types=1);

/**
 * Панель администратора: список заявок, фильтры, пагинация, смена статуса.
 */
final class AdminController
{
    private static function requireAdmin(): void
    {
        if (!Auth::isAdmin()) {
            flash('error', 'Доступ только для администратора');
            redirect('/login');
        }
    }

    public static function index(): void
    {
        self::requireAdmin();

        $status = $_GET['status'] ?? '';
        $search = trim($_GET['q'] ?? '');
        $page   = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = Config::ADMIN_PER_PAGE;

        $statusFilter = in_array($status, Config::STATUSES, true) ? $status : null;

        $result = Request::adminList($statusFilter, $search, $page, $perPage);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        view('admin', [
            'rows'        => $result['rows'],
            'total'       => $result['total'],
            'page'        => $page,
            'totalPages'  => $totalPages,
            'status'      => $status,
            'search'      => $search,
        ]);
    }

    public static function updateStatus(): void
    {
        self::requireAdmin();

        $id     = (int) ($_POST['id'] ?? 0);
        $status = (string) ($_POST['status'] ?? '');

        if (!in_array($status, Config::STATUSES, true) || Request::find($id) === null) {
            flash('error', 'Не удалось изменить статус');
            redirect('/admin');
        }

        Request::updateStatus($id, $status);
        flash('success', 'Статус заявки №' . $id . ' изменён на «' . $status . '»');

        // Сохраняем фильтры/страницу при возврате.
        $query = http_build_query(array_filter([
            'status' => $_POST['return_status'] ?? '',
            'q'      => $_POST['return_q'] ?? '',
            'page'   => $_POST['return_page'] ?? '',
        ]));
        redirect('/admin' . ($query ? '?' . $query : ''));
    }
}
