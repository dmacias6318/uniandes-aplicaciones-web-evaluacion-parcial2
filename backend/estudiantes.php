<?php

require_once __DIR__ . "/cors.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/validaciones.php";
require_once __DIR__ . "/estudiante.php";

cors_headers();
header("Content-Type: application/json; charset=UTF-8");

bd_inicializar();
sesion_iniciar();
sesion_requerida();

$metodo = $_SERVER["REQUEST_METHOD"];
$datos = json_decode(file_get_contents("php://input") ?: "", true);

$estudiante = new Estudiante();
if (!$estudiante->conectado()) {
    json_respuesta(503, [
        "error" => "service_unavailable",
        "message" => "No se pudo conectar con la base de datos."
    ]);
    exit();
}

switch ($metodo) {
    case "GET":
        $estudiante->id = intval($_GET["id"] ?? 0);
        if ($estudiante->id > 0) {
            $fila = $estudiante->buscar();
            if ($fila === null) {
                json_respuesta(404, [
                    "error" => "not_found",
                    "message" => "El estudiante no existe."
                ]);
                break;
            }
            json_respuesta(200, $fila);
        } else {
            $lista = $estudiante->listar();
            json_respuesta(200, $lista ?? []);
        }
        break;

    case "POST":
        csrf_validar();
        $estudiante->nombre           = validar_campo($datos, "nombre", 100);
        $estudiante->apellido         = validar_campo($datos, "apellido", 100);
        $estudiante->fecha_nacimiento = validar_fecha($datos);
        $estudiante->grado            = validar_campo($datos, "grado", 50);

        if ($estudiante->nombre === null || $estudiante->apellido === null ||
            $estudiante->fecha_nacimiento === null || $estudiante->grado === null) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "Nombre, apellido, fecha de nacimiento (AAAA-MM-DD) y grado son obligatorios."
            ]);
            break;
        }

        if (!$estudiante->insertar()) {
            json_respuesta(400, [
                "error" => "insert_failed",
                "message" => "No se pudo guardar el estudiante."
            ]);
            break;
        }
        $estudiante->id = $estudiante->conexion_id();
        $fila = $estudiante->buscar();
        json_respuesta(201, $fila ?? []);
        break;

    case "PUT":
        csrf_validar();
        $estudiante->id = intval($_GET["id"] ?? 0);
        if ($estudiante->id <= 0 || $estudiante->buscar() === null) {
            json_respuesta(404, [
                "error" => "not_found",
                "message" => "El estudiante no existe."
            ]);
            break;
        }
        $estudiante->nombre           = validar_campo($datos, "nombre", 100);
        $estudiante->apellido         = validar_campo($datos, "apellido", 100);
        $estudiante->fecha_nacimiento = validar_fecha($datos);
        $estudiante->grado            = validar_campo($datos, "grado", 50);

        if ($estudiante->nombre === null || $estudiante->apellido === null ||
            $estudiante->fecha_nacimiento === null || $estudiante->grado === null) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "Nombre, apellido, fecha de nacimiento (AAAA-MM-DD) y grado son obligatorios."
            ]);
            break;
        }
        if (!$estudiante->actualizar()) {
            json_respuesta(400, [
                "error" => "update_failed",
                "message" => "No se pudo actualizar el estudiante."
            ]);
            break;
        }
        json_respuesta(200, $estudiante->buscar() ?? []);
        break;

    case "DELETE":
        csrf_validar();
        $estudiante->id = intval($_GET["id"] ?? 0);
        if ($estudiante->id <= 0 || $estudiante->buscar() === null) {
            json_respuesta(404, [
                "error" => "not_found",
                "message" => "El estudiante no existe."
            ]);
            break;
        }
        if (!$estudiante->eliminar()) {
            json_respuesta(400, [
                "error" => "delete_failed",
                "message" => "No se pudo eliminar el estudiante."
            ]);
            break;
        }
        http_response_code(204);
        break;

    default:
        json_respuesta(405, [
            "error" => "method_not_allowed",
            "message" => "Método no permitido."
        ]);
}
