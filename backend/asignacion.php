<?php

require_once __DIR__ . "/conexion.php";

class Asignacion {

    private $conexion;

    public $id;
    public $profesor_id;
    public $grado;
    public $materia;

    public function __construct() {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function conectado(): bool {
        return $this->conexion !== null;
    }

    public function conexion_id(): int {
        return $this->conexion !== null ? (int) $this->conexion->insert_id : 0;
    }

    public function profesor_existe(): bool {
        if ($this->conexion === null) return false;
        $stmt = $this->conexion->prepare("SELECT COUNT(*) AS n FROM profesores WHERE profesor_id = ?");
        $stmt->bind_param("i", $this->profesor_id);
        $stmt->execute();
        $n = (int) $stmt->get_result()->fetch_assoc()["n"];
        return $n > 0;
    }

    public function listar(): ?array {
        if ($this->conexion === null) return null;
        $resultado = $this->conexion->query(
            "SELECT a.asignacion_id, a.profesor_id, a.grado, a.materia,
                    p.nombre AS profesor_nombre,
                    p.apellido AS profesor_apellido,
                    p.especialidad
             FROM asignaciones a
             INNER JOIN profesores p ON p.profesor_id = a.profesor_id
             ORDER BY a.asignacion_id ASC"
        );
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function buscar(): ?array {
        if ($this->conexion === null) return null;
        $stmt = $this->conexion->prepare(
            "SELECT a.asignacion_id, a.profesor_id, a.grado, a.materia,
                    p.nombre AS profesor_nombre,
                    p.apellido AS profesor_apellido,
                    p.especialidad
             FROM asignaciones a
             INNER JOIN profesores p ON p.profesor_id = a.profesor_id
             WHERE a.asignacion_id = ?"
        );
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        return $fila ?: null;
    }

    public function insertar(): bool {
        if ($this->conexion === null) return false;
        $sql = "INSERT INTO asignaciones
                (profesor_id, grado, materia)
                VALUES (?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "iss",
            $this->profesor_id,
            $this->grado,
            $this->materia
        );
        return $stmt->execute();
    }

    public function actualizar(): bool {
        if ($this->conexion === null) return false;
        $sql = "UPDATE asignaciones SET
                profesor_id = ?,
                grado = ?,
                materia = ?
                WHERE asignacion_id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "issi",
            $this->profesor_id,
            $this->grado,
            $this->materia,
            $this->id
        );
        return $stmt->execute();
    }

    public function eliminar(): bool {
        if ($this->conexion === null) return false;
        $stmt = $this->conexion->prepare("DELETE FROM asignaciones WHERE asignacion_id = ?");
        $stmt->bind_param("i", $this->id);
        return $stmt->execute();
    }
}
