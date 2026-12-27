<?php
// کلاس پایه‌ی همه‌ی کنترلرها
abstract class Controller
{
    // نمایش view داخل قالب اصلی
    protected function view(string $name, array $data = []): void
    {
        $isAdmin = Auth::check() && ((new User())->find(Auth::id())['is_admin'] ?? false);
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . "/../views/{$name}.php";
        require __DIR__ . '/../views/layouts/main.php';
    }

    // رفتن به صفحه‌ی دیگر
    protected function redirect(string $page): never
    {
        header('Location: index.php?page=' . $page);
        exit;
    }

    // فقط کاربر واردشده
    protected function requireLogin(): void
    {
        if (Auth::check() && !(new User())->find(Auth::id())) {
            Auth::logout();
        }
        if (!Auth::check()) {
            $this->redirect('login');
        }
    }

    // برای همه‌ی عملیاتی که چیزی را تغییر می‌دهند
    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->abort(405, 'درخواست نامعتبر است.');
        }
    }

    // خواندن ورودی متنی فرم
    protected function input(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    // بدون trim، برای رمز عبور
    protected function rawInput(string $key): string
    {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? $value : '';
    }

    // تاریخ خالی = null، تاریخ نادرست = false
    protected function dateInput(string $key): string|null|false
    {
        $value = $this->input($key);
        if ($value === '') {
            return null;
        }
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $value : false;
    }

    protected function queryId(string $key = 'id'): int
    {
        return (int) ($_GET[$key] ?? 0);
    }

    // شخصی: فقط صاحبش مدیریت می‌کند؛ گروهی: فقط مدیر گروه
    protected function canManage(array $item): bool
    {
        if ($item['group_id'] === null) {
            return $item['owner_user_id'] === Auth::id();
        }
        return (new Group())->roleOf($item['group_id'], Auth::id()) === 'manager';
    }

    // دیدن: صاحب مورد شخصی یا هر عضو گروه
    protected function canSee(array $item): bool
    {
        if ($item['group_id'] === null) {
            return $item['owner_user_id'] === Auth::id();
        }
        return (new Group())->roleOf($item['group_id'], Auth::id()) !== null;
    }

    // اضافه کردن مسئول‌ها و دسترسی هر تسک برای نمایش
    protected function prepareTasks(array $tasks, bool $canManage): array
    {
        $model = new Task();
        foreach ($tasks as &$task) {
            $task['assignees'] = $task['group_id'] ? $model->assignees($task['id']) : [];
            $task['can_status'] = $canManage || $model->isAssignee($task['id'], Auth::id());
        }
        return $tasks;
    }

    protected function abort(int $code, string $message): never
    {
        http_response_code($code);
        exit($message);
    }
}
