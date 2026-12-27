<?php
// گروه‌ها، اعضا و درخواست‌های عضویت
class Group extends Model
{
    protected string $table = 'user_groups';

    public function all(): array
    {
        return $this->query(
            'SELECT g.id, g.name, u.email AS owner_email FROM user_groups g
             JOIN users u ON u.id = g.owner_user_id ORDER BY g.id'
        )->fetchAll();
    }

    public function allForUser(int $userId): array
    {
        return $this->query(
            'SELECT g.*, m.role FROM user_groups g JOIN group_members m ON m.group_id = g.id
             WHERE m.user_id = ? ORDER BY g.id DESC', [$userId]
        )->fetchAll();
    }

    // سازنده‌ی گروه خودکار مدیر می‌شود
    public function create(int $ownerId, string $name): int
    {
        $this->query('INSERT INTO user_groups (owner_user_id, name) VALUES (?, ?)', [$ownerId, $name]);
        $id = $this->lastId();
        $this->addMember($id, $ownerId, 'manager');
        $this->newInviteCode($id);
        return $id;
    }

    // نقش کاربر در گروه؛ null یعنی عضو نیست
    public function roleOf(int $groupId, int $userId): ?string
    {
        $role = $this->query(
            'SELECT role FROM group_members WHERE group_id = ? AND user_id = ?', [$groupId, $userId]
        )->fetchColumn();
        return $role ?: null;
    }

    // اعضای گروه
    public function members(int $groupId): array
    {
        return $this->query(
            'SELECT u.id, u.first_name, u.last_name, u.email, m.role
             FROM group_members m JOIN users u ON u.id = m.user_id WHERE m.group_id = ?', [$groupId]
        )->fetchAll();
    }

    // افزودن عضو با ایمیل
    public function addMember(int $groupId, int $userId, string $role = 'member'): void
    {
        $this->query(
            'INSERT INTO group_members (group_id, user_id, role) VALUES (?, ?, ?)', [$groupId, $userId, $role]
        );
    }

    // کد ۸ حرفی تصادفی
    public function newInviteCode(int $groupId): void
    {
        $code = strtoupper(bin2hex(random_bytes(4)));
        $this->query('UPDATE user_groups SET invite_code = ? WHERE id = ?', [$code, $groupId]);
    }

    // پیدا کردن گروه با کد دعوت
    public function findByCode(string $code): ?array
    {
        return $this->query('SELECT * FROM user_groups WHERE invite_code = ?', [$code])->fetch() ?: null;
    }

    public function requestJoin(int $groupId, int $userId): void
    {
        // INSERT IGNORE: درخواست تکراری دوباره ثبت نمی‌شود
        $this->query('INSERT IGNORE INTO join_requests (group_id, user_id) VALUES (?, ?)', [$groupId, $userId]);
    }

    // درخواست‌های منتظر تأیید
    public function joinRequests(int $groupId): array
    {
        return $this->query(
            'SELECT u.id, u.first_name, u.last_name, u.email
             FROM join_requests r JOIN users u ON u.id = r.user_id
             WHERE r.group_id = ? ORDER BY r.created_at', [$groupId]
        )->fetchAll();
    }

    public function hasRequest(int $groupId, int $userId): bool
    {
        return (bool) $this->query(
            'SELECT 1 FROM join_requests WHERE group_id = ? AND user_id = ?', [$groupId, $userId]
        )->fetchColumn();
    }

    public function deleteRequest(int $groupId, int $userId): void
    {
        $this->query('DELETE FROM join_requests WHERE group_id = ? AND user_id = ?', [$groupId, $userId]);
    }

    // مسئولیت‌های عضو در تسک‌های همین گروه هم پاک می‌شود
    public function removeMember(int $groupId, int $userId): void
    {
        $this->query(
            'DELETE FROM task_assignees WHERE user_id = ? AND task_id IN (SELECT id FROM tasks WHERE group_id = ?)',
            [$userId, $groupId]
        );
        $this->query('DELETE FROM group_members WHERE group_id = ? AND user_id = ?', [$groupId, $userId]);
    }
}
