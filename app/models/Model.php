<?php
// ============================================================
// ODE — Base Model
// All models extend this for shared DB access
// ============================================================

abstract class Model {
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct() {
        $this->db = Database::connect();
    }

    // ── Find by primary key ───────────────────────────────────
    public function find(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // ── Fetch all rows with optional WHERE ────────────────────
    public function all(array $where = [], int $limit = 100, int $offset = 0): array {
        $sql    = "SELECT * FROM `{$this->table}`";
        $params = [];
        if (!empty($where)) {
            $clauses = array_map(fn($k) => "`$k` = ?", array_keys($where));
            $sql    .= ' WHERE ' . implode(' AND ', $clauses);
            $params  = array_values($where);
        }
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ── Count rows ────────────────────────────────────────────
    public function count(array $where = []): int {
        $sql    = "SELECT COUNT(*) FROM `{$this->table}`";
        $params = [];
        if (!empty($where)) {
            $clauses = array_map(fn($k) => "`$k` = ?", array_keys($where));
            $sql    .= ' WHERE ' . implode(' AND ', $clauses);
            $params  = array_values($where);
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // ── Insert ────────────────────────────────────────────────
    public function insert(array $data): int {
        $cols     = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare(
            "INSERT INTO `{$this->table}` (`$cols`) VALUES ($placeholders)"
        );
        $stmt->execute(array_values($data));
        return (int) $this->db->lastInsertId();
    }

    // ── Update ────────────────────────────────────────────────
    public function update(int $id, array $data): bool {
        $sets   = implode(', ', array_map(fn($k) => "`$k` = ?", array_keys($data)));
        $params = array_values($data);
        $params[] = $id;
        $stmt = $this->db->prepare(
            "UPDATE `{$this->table}` SET $sets WHERE `{$this->primaryKey}` = ?"
        );
        return $stmt->execute($params);
    }

    // ── Delete ────────────────────────────────────────────────
    public function delete(int $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?"
        );
        return $stmt->execute([$id]);
    }

    // ── Raw query helper ─────────────────────────────────────
    public function query(string $sql, array $params = []): array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
