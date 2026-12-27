<?php
// کوئری‌های جدول users
class User extends Model
{
    protected string $table = 'users';

    // تعداد تسک‌ها = تسک‌های شخصی + تسک‌های گروهیِ سپرده‌شده به کاربر
    public function allWithTaskStats(): array
    {
        return $this->query(
            "SELECT u.id, u.first_name, u.last_name, u.email,
                    COUNT(t.status) AS total_tasks,
                    COALESCE(SUM(t.status = 'done'), 0) AS done_tasks
             FROM users u
             LEFT JOIN (
                 SELECT owner_user_id AS user_id, status FROM tasks WHERE owner_user_id IS NOT NULL
                 UNION ALL
                 SELECT a.user_id, tasks.status FROM task_assignees a JOIN tasks ON tasks.id = a.task_id
             ) t ON t.user_id = u.id
             GROUP BY u.id, u.first_name, u.last_name, u.email
             ORDER BY u.id"
        )->fetchAll();
    }

    public function ownsGroup(int $id): bool
    {
        return (bool) $this->query('SELECT 1 FROM user_groups WHERE owner_user_id = ? LIMIT 1', [$id])->fetchColumn();
    }

    // اول داده‌های شخصی، بعد خود کاربر؛ یا همه حذف می‌شوند یا هیچ‌کدام
    public function deleteWithData(int $id): void
    {
        $this->transaction(function () use ($id) {
            $this->query('DELETE FROM goals WHERE owner_user_id = ? AND group_id IS NULL', [$id]);
            $this->query('DELETE FROM tasks WHERE owner_user_id = ?', [$id]);
            $this->delete($id);
        });
    }

    // پیدا کردن کاربر با ایمیل
    public function findByEmail(string $email): ?array
    {
        return $this->query('SELECT * FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }

    // ساخت مورد جدید
    public function create(string $firstName, string $lastName, string $email, string $password): int
    {
        $this->query(
            'INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)',
            [$firstName, $lastName, $email, password_hash($password, PASSWORD_DEFAULT)]
        );
        return $this->lastId();
    }

    // به‌روزرسانی نام و ایمیل
    public function updateProfile(int $id, string $firstName, string $lastName, string $email): void
    {
        $this->query(
            'UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?',
            [$firstName, $lastName, $email, $id]
        );
    }

    // ذخیره‌ی هش رمز جدید
    public function updatePassword(int $id, string $password): void
    {
        $this->query(
            'UPDATE users SET password = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), $id]
        );
    }
}
