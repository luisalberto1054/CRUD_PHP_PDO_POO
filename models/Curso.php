<?php
class Curso {
    public function __construct(private PDO $db) {}

    public function all(): array {
        return $this->db->query("SELECT * FROM cursos ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM cursos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $nombre, string $descripcion, int $creditos): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO cursos (nombre, descripcion, creditos) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$nombre, $descripcion, $creditos]);
    }

    public function update(int $id, string $nombre, string $descripcion, int $creditos): bool {
        $stmt = $this->db->prepare(
            "UPDATE cursos SET nombre=?, descripcion=?, creditos=? WHERE id=?"
        );
        return $stmt->execute([$nombre, $descripcion, $creditos, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM cursos WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
