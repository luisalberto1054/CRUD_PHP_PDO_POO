<?php
class Inscripcion {
    public function __construct(private PDO $db) {}

    public function all(): array {
        $sql = "SELECT i.id, i.fecha_inscripcion,
                       CONCAT(e.nombres, ' ', e.apellidos) AS estudiante,
                       c.nombre AS curso
                FROM inscripciones i
                INNER JOIN estudiantes e ON e.id=i.estudiante_id
                INNER JOIN cursos c ON c.id=i.curso_id
                ORDER BY i.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function create(int $estudianteId, int $cursoId, string $fecha): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO inscripciones (estudiante_id, curso_id, fecha_inscripcion)
             VALUES (?, ?, ?)"
        );
        return $stmt->execute([$estudianteId, $cursoId, $fecha]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM inscripciones WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
