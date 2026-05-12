<?php

class EmployeeModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM employees ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM employees WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function countAll(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM employees')->fetchColumn();
    }

    public function insert(array $data): bool
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $cols         = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare("INSERT INTO employees ($cols) VALUES ($placeholders)");
        return $stmt->execute(array_values($data));
    }

    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $sets = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $stmt = $this->db->prepare("UPDATE employees SET $sets WHERE id = ?");
        return $stmt->execute([...array_values($data), $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM employees WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function employeeIdExists(string $employeeId, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM employees WHERE employee_id = ? AND id != ?');
        $stmt->execute([$employeeId, $excludeId]);
        return (bool)$stmt->fetch();
    }
}
