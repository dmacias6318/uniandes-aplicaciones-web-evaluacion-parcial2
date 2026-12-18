<?php

require_once __DIR__ . "/conexion.php";

class Estudiante {

    private $conexion;

    public $id;
    public $nombre;
    public $apellido;
    public $fecha_nacimiento;
    public $grado;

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

    public function listar(): ?array {
        if ($this->conexion === null) return null;
        $resultado = $this->conexion->query(
            "SELECT estudiante_id, nombre, apellido, fecha_nacimiento, grado
             FROM estudiantes ORDER BY estudiante_id ASC"
        );
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function buscar(): ?array {
        if ($this->conexion === null) return null;
        $stmt = $this->conexion->prepare(
            "SELECT estudiante_id, nombre, apellido, fecha_nacimiento, grado
             FROM estudiantes WHERE estudiante_id = ?"
        );
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        return $fila ?: null;
    }

    public function insertar(): bool {
        if ($this->conexion === null) return false;
        $sql = "INSERT INTO estudiantes
                (nombre, apellido, fecha_nacimiento, grado)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $this->nombre,
            $this->apellido,
            $this->fecha_nacimiento,
            $this->grado
        );
        return $stmt->execute();
    }

    public function actualizar(): bool {
        if ($this->conexion === null) return false;
        $sql = "UPDATE estudiantes SET
                nombre = ?,
                apellido = ?,
                fecha_nacimiento = ?,
                grado = ?
                WHERE estudiante_id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $this->nombre,
            $this->apellido,
            $this->fecha_nacimiento,
            $this->grado,
            $this->id
        );
        return $stmt->execute();
    }

    public function eliminar(): bool {
        if ($this->conexion === null) return false;
        $stmt = $this->conexion->prepare("DELETE FROM estudiantes WHERE estudiante_id = ?");
        $stmt->bind_param("i", $this->id);
        return $stmt->execute();
    }
}
