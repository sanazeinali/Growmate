<?php
// تسک‌ها، زیرتسک‌ها و مسئول‌ها
class Task extends Model
{
    protected string $table = 'tasks';

    public const STATUS_LABELS = ['todo' => 'انجام نشده', 'doing' => 'در حال انجام', 'done' => 'انجام شده'];

    public function allPersonal(int $userId): array
    {
        return $this->query(
            'SELECT * FROM tasks WHERE owner_user_id = ? AND group_id IS NULL ORDER BY id DESC',
            [$userId]
        )->fetchAll();
    }

    public function allForGroup(int $groupId): array
    {
        return $this->query('SELECT * FROM tasks WHERE group_id = ? ORDER BY id DESC', [$groupId])->fetchAll();
    }

    public function allForGoal(int $goalId): array
    {
        return $this->query('SELECT * FROM tasks WHERE goal_id = ? ORDER BY id DESC', [$goalId])->fetchAll();
    }

    public function assignmentsForGroup(int $groupId): array
    {
        return $this->query(
            'SELECT a.user_id, t.id, t.title, t.status
             FROM task_assignees a JOIN tasks t ON t.id = a.task_id
             WHERE t.group_id = ? ORDER BY t.id', [$groupId]
        )->fetchAll();
    }

    public function assignedTo(int $userId): array
    {
        return $this->query(
            'SELECT t.* FROM tasks t JOIN task_assignees a ON a.task_id = t.id
             WHERE a.user_id = ? ORDER BY t.id DESC', [$userId]
        )->fetchAll();
    }

    // تسک شخصی: owner_user_id پر و group_id خالی؛ تسک گروهی: برعکس
    public function create(int $userId, ?int $groupId, array $data): void
    {
        $this->query(
            'INSERT INTO tasks (goal_id, parent_task_id, owner_user_id, group_id, created_by,
                                title, description, importance, urgency, due_date)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$data['goal_id'], $data['parent_task_id'], $groupId ? null : $userId, $groupId, $userId,
             $data['title'], $data['description'], $data['importance'], $data['urgency'], $data['due_date']]
        );
        $this->syncParent($data['parent_task_id']);
    }

    // ذخیره‌ی تغییرات
    public function update(int $id, array $data): void
    {
        $this->query(
            'UPDATE tasks SET title = ?, description = ?, importance = ?, urgency = ?, due_date = ? WHERE id = ?',
            [$data['title'], $data['description'], $data['importance'], $data['urgency'], $data['due_date'], $id]
        );
    }

    public function setStatus(int $id, string $status): void
    {
        $this->query('UPDATE tasks SET status = ? WHERE id = ?', [$status, $id]);
        $this->syncParent($this->find($id)['parent_task_id']);
    }

    // حذف
    public function delete(int $id): void
    {
        $parentId = $this->find($id)['parent_task_id'] ?? null;
        parent::delete($id);
        $this->syncParent($parentId);
    }

    // همه‌ی زیرتسک‌ها انجام شده ← تسک انجام شده؛ وگرنه تسکِ «انجام شده» به «در حال انجام» برمی‌گردد
    private function syncParent(?int $parentId): void
    {
        if ($parentId === null) {
            return;
        }
        $row = $this->query(
            "SELECT COUNT(*) AS total, COALESCE(SUM(status = 'done'), 0) AS done
             FROM tasks WHERE parent_task_id = ?", [$parentId]
        )->fetch();

        if ($row['total'] == 0) {
            return;
        }
        if ($row['total'] == $row['done']) {
            $this->query("UPDATE tasks SET status = 'done' WHERE id = ?", [$parentId]);
        } else {
            $this->query("UPDATE tasks SET status = 'doing' WHERE id = ? AND status = 'done'", [$parentId]);
        }
    }

    public function assignees(int $taskId): array
    {
        return $this->query(
            'SELECT u.id, u.first_name, u.last_name FROM task_assignees a
             JOIN users u ON u.id = a.user_id WHERE a.task_id = ?', [$taskId]
        )->fetchAll();
    }

    public function isAssignee(int $taskId, int $userId): bool
    {
        return (bool) $this->query(
            'SELECT 1 FROM task_assignees WHERE task_id = ? AND user_id = ?', [$taskId, $userId]
        )->fetchColumn();
    }

    // سپردن تسک به یک عضو
    public function assign(int $taskId, int $userId): void
    {
        if (!$this->isAssignee($taskId, $userId)) {
            $this->query('INSERT INTO task_assignees (task_id, user_id) VALUES (?, ?)', [$taskId, $userId]);
        }
    }

    // برداشتن مسئول
    public function unassign(int $taskId, int $userId): void
    {
        $this->query('DELETE FROM task_assignees WHERE task_id = ? AND user_id = ?', [$taskId, $userId]);
    }
}
