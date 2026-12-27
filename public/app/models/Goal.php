<?php
// هدف‌ها به همراه تعداد تسک‌ها برای محاسبه‌ی پیشرفت
class Goal extends Model
{
    protected string $table = 'goals';

    private const WITH_PROGRESS =
        'SELECT g.*, (SELECT name FROM user_groups WHERE id = g.group_id) AS group_name,
                COUNT(t.id) AS total_tasks, COALESCE(SUM(t.status = \'done\'), 0) AS done_tasks
         FROM goals g LEFT JOIN tasks t ON t.goal_id = g.id';

    public function allPersonal(int $userId): array
    {
        $sql = self::WITH_PROGRESS . ' WHERE g.owner_user_id = ? AND g.group_id IS NULL GROUP BY g.id ORDER BY g.id DESC';
        return $this->query($sql, [$userId])->fetchAll();
    }

    // هدف‌های همه‌ی گروه‌هایی که کاربر عضو آن‌هاست
    public function allFromGroups(int $userId): array
    {
        $sql = self::WITH_PROGRESS . ' WHERE g.group_id IN (SELECT group_id FROM group_members WHERE user_id = ?)
                GROUP BY g.id ORDER BY g.id DESC';
        return $this->query($sql, [$userId])->fetchAll();
    }

    public function allForGroup(int $groupId): array
    {
        $sql = self::WITH_PROGRESS . ' WHERE g.group_id = ? GROUP BY g.id ORDER BY g.id DESC';
        return $this->query($sql, [$groupId])->fetchAll();
    }

    public function findWithProgress(int $id): ?array
    {
        $sql = self::WITH_PROGRESS . ' WHERE g.id = ? GROUP BY g.id';
        return $this->query($sql, [$id])->fetch() ?: null;
    }

    // ساخت مورد جدید
    public function create(int $userId, ?int $groupId, array $data): int
    {
        $this->query(
            'INSERT INTO goals (owner_user_id, group_id, title, description, start_date, end_date)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$userId, $groupId, $data['title'], $data['description'], $data['start_date'], $data['end_date']]
        );
        return $this->lastId();
    }

    // ذخیره‌ی تغییرات
    public function update(int $id, array $data): void
    {
        $this->query(
            'UPDATE goals SET title = ?, description = ?, start_date = ?, end_date = ?, status = ? WHERE id = ?',
            [$data['title'], $data['description'], $data['start_date'], $data['end_date'], $data['status'], $id]
        );
    }
}
