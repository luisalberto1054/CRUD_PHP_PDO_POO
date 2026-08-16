<?php
class Estudiante {
    public function __construct(private PDO $db) {}

    public function all(): array {
        return $this->db->query("SELECT * FROM estudiantes ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM estudiantes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $nombres, string $apellidos, string $email): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO estudiantes (nombres, apellidos, email) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$nombres, $apellidos, $email]);
    }

    public function update(int $id, string $nombres, string $apellidos, string $email): bool {
        $stmt = $this->db->prepare(
            "UPDATE estudiantes SET nombres=?, apellidos=?, email=? WHERE id=?"
        );
        return $stmt->execute([$nombres, $apellidos, $email, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM estudiantes WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
