<?php

require_once __DIR__ . "/conexion.php";

class Profesor {

    private $conexion;

    public $id;
    public $nombre;
    public $apellido;
    public $especialidad;
    public $email;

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

    public function ultimo_error(): int {
        return $this->conexion !== null ? (int) $this->conexion->errno : 0;
    }

    public function listar(): ?array {
        if ($this->conexion === null) return null;
        $resultado = $this->conexion->query(
            "SELECT profesor_id, nombre, apellido, especialidad, email
             FROM profesores ORDER BY profesor_id ASC"
        );
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function buscar(): ?array {
        if ($this->conexion === null) return null;
        $stmt = $this->conexion->prepare(
            "SELECT profesor_id, nombre, apellido, especialidad, email
             FROM profesores WHERE profesor_id = ?"
        );
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        return $fila ?: null;
    }

    public function insertar(): bool {
        if ($this->conexion === null) return false;
        $sql = "INSERT INTO profesores
                (nombre, apellido, especialidad, email)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $this->nombre,
            $this->apellido,
            $this->especialidad,
            $this->email
        );
        return $stmt->execute();
    }

    public function actualizar(): bool {
        if ($this->conexion === null) return false;
        $sql = "UPDATE profesores SET
                nombre = ?,
                apellido = ?,
                especialidad = ?,
                email = ?
                WHERE profesor_id = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $this->nombre,
            $this->apellido,
            $this->especialidad,
            $this->email,
            $this->id
        );
        return $stmt->execute();
    }

    public function eliminar(): bool {
        if ($this->conexion === null) return false;
        $stmt = $this->conexion->prepare("DELETE FROM profesores WHERE profesor_id = ?");
        $stmt->bind_param("i", $this->id);
        return $stmt->execute();
    }
}
