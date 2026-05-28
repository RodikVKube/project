<?php
declare(strict_types=1);

/**
 * Заявки пользователя: список, создание, отзыв.
 */
final class RequestController
{
    private static function requireUser(): User
    {
        $user = Auth::user();
        if ($user === null) {
            flash('error', 'Сначала войдите в систему');
            redirect('/login');
        }
        return $user;
    }

    /** Страница просмотра заявок + форма отзыва. */
    public static function index(): void
    {
        $user = self::requireUser();
        $requests = Request::forUser($user->id);
        view('requests', ['user' => $user, 'requests' => $requests]);
    }

    public static function showCreate(): void
    {
        $user = self::requireUser();
        view('create_request', ['user' => $user, 'old' => [], 'errors' => []]);
    }

    public static function create(): void
    {
        $user = self::requireUser();

        $course   = trim($_POST['course_name'] ?? '');
        $date     = trim($_POST['start_date'] ?? '');
        $payment  = trim($_POST['payment_method'] ?? '');

        $v = new Validator();
        $v->inList('course_name', $course, Config::COURSES, 'Выберите курс из списка')
          ->date($date)
          ->inList('payment_method', $payment, array_keys(Config::PAYMENT_METHODS), 'Выберите способ оплаты');

        $old = ['course_name' => $course, 'start_date' => $date, 'payment_method' => $payment];

        if (!$v->isValid()) {
            view('create_request', ['user' => $user, 'old' => $old, 'errors' => $v->errors()]);
            return;
        }

        Request::create($user->id, $course, $date, $payment);
        flash('success', 'Заявка отправлена администратору на рассмотрение');
        redirect('/requests');
    }

    /** Оставить отзыв — только по завершённой заявке. */
    public static function review(): void
    {
        $user = self::requireUser();

        $requestId = (int) ($_POST['request_id'] ?? 0);
        $rating    = (int) ($_POST['rating'] ?? 0);
        $body      = trim($_POST['body'] ?? '');

        $request = Request::find($requestId);

        // Заявка должна принадлежать пользователю и быть завершённой.
        if ($request === null || (int) $request['user_id'] !== $user->id) {
            flash('error', 'Заявка не найдена');
            redirect('/requests');
        }
        if ($request['status'] !== Config::STATUS_DONE) {
            flash('error', 'Отзыв можно оставить только после завершения обучения');
            redirect('/requests');
        }
        if (Review::existsForRequest($requestId)) {
            flash('error', 'Вы уже оставили отзыв по этой заявке');
            redirect('/requests');
        }
        if ($rating < 1 || $rating > 5 || $body === '') {
            flash('error', 'Поставьте оценку и напишите отзыв');
            redirect('/requests');
        }

        Review::create($requestId, $rating, $body);
        flash('success', 'Спасибо за отзыв!');
        redirect('/requests');
    }
}
