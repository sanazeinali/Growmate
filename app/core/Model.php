<?php
// کلاس پایه‌ی همه‌ی مدل‌ها
abstract class Model
{
    private PDO $db;
    protected string $table; // هر مدل اسم جدول خودش را می‌دهد

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // همه‌ی کوئری‌ها به صورت Prepared اجرا می‌شوند
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement;
    }

    protected function lastId(): int
    {
        return (int) $this->db->lastInsertId();
    }

    // یا همه‌ی کوئری‌ها اجرا می‌شوند یا هیچ‌کدام
    protected function transaction(callable $work): void
    {
        $this->db->beginTransaction();
        try {
            $work();
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // پیدا کردن با شناسه
    public function find(int $id): ?array
    {
        $row = $this->query("SELECT * FROM {$this->table} WHERE id = ?", [$id])->fetch();
        return $row ?: null;
    }

    // حذف
    public function delete(int $id): void
    {
        $this->query("DELETE FROM {$this->table} WHERE id = ?", [$id]);
    }
}
