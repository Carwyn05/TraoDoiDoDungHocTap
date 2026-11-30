<?php

abstract class Model
{
    protected PDO $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    protected function fetchValue(string $sql, array $params = []): mixed
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function lastInsertId(): int
    {
        return (int)$this->db->lastInsertId();
    }

    public function all(string $orderBy = ''): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy !== '') {
            $sql .= ' ORDER BY ' . $this->safeOrderBy($orderBy);
        }
        return $this->fetchAll($sql);
    }

    public function find(int|string $id): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1",
            [$id]
        );
    }

    public function count(string $where = '1=1', array $params = []): int
    {
        return (int)$this->fetchValue("SELECT COUNT(*) FROM {$this->table} WHERE $where", $params);
    }

    public function insert(array $data): int
    {
        $cols = [];
        foreach (array_keys($data) as $col) {
            $cols[] = $this->safeName($col);
        }
        $marks = implode(', ', array_fill(0, count($cols), '?'));
        $this->execute(
            "INSERT INTO {$this->table} (" . implode(', ', $cols) . ") VALUES ($marks)",
            array_values($data)
        );
        return $this->lastInsertId();
    }

    public function update(int|string $id, array $data): bool
    {
        if (!$data) {
            return false;
        }
        $sets = [];
        foreach (array_keys($data) as $col) {
            $sets[] = $this->safeName($col) . ' = ?';
        }
        $params = array_values($data);
        $params[] = $id;
        $this->execute(
            "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE {$this->primaryKey} = ?",
            $params
        );
        return true;
    }

    public function delete(int|string $id): bool
    {
        return $this->execute("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]) > 0;
    }

    private function safeName(string $name): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Tên cột không hợp lệ: $name");
        }
        return $name;
    }

    private function safeOrderBy(string $orderBy): string
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*(\s+(ASC|DESC))?$/i', $orderBy)) {
            throw new InvalidArgumentException("ORDER BY không hợp lệ: $orderBy");
        }
        return $orderBy;
    }
}