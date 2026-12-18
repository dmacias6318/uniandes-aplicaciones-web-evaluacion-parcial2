<?php

require_once __DIR__ . "/cors.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/validaciones.php";
require_once __DIR__ . "/asignacion.php";

cors_headers();
header("Content-Type: application/json; charset=UTF-8");

bd_inicializar();
sesion_iniciar();
sesion_requerida();

$metodo = $_SERVER["REQUEST_METHOD"];
$datos = json_decode(file_get_contents("php://input") ?: "", true);

$asignacion = new Asignacion();
if (!$asignacion->conectado()) {
    json_respuesta(503, [
        "error" => "service_unavailable",
        "message" => "No se pudo conectar con la base de datos."
    ]);
    exit();
}

switch ($metodo) {
    case "GET":
        $asignacion->id = intval($_GET["id"] ?? 0);
        if ($asignacion->id > 0) {
            $fila = $asignacion->buscar();
            if ($fila === null) {
                json_respuesta(404, [
                    "error" => "not_found",
                    "message" => "La asignación no existe."
                ]);
                break;
            }
            json_respuesta(200, $fila);
        } else {
            $lista = $asignacion->listar();
            json_respuesta(200, $lista ?? []);
        }
        break;

    case "POST":
        csrf_validar();
        $asignacion->profesor_id = validar_entero_positivo($datos, "profesor_id") ?? 0;
        $asignacion->grado       = validar_campo($datos, "grado", 50);
        $asignacion->materia     = validar_campo($datos, "materia", 100);

        if ($asignacion->profesor_id <= 0 ||
            $asignacion->grado === null || $asignacion->materia === null) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "Profesor, grado y materia son obligatorios."
            ]);
            break;
        }
        if (!$asignacion->profesor_existe()) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "El profesor indicado no existe."
            ]);
            break;
        }

        if (!$asignacion->insertar()) {
            json_respuesta(400, [
                "error" => "insert_failed",
                "message" => "No se pudo guardar la asignación."
            ]);
            break;
        }
        $asignacion->id = $asignacion->conexion_id();
        $fila = $asignacion->buscar();
        json_respuesta(201, $fila ?? []);
        break;

    case "PUT":
        csrf_validar();
        $asignacion->id = intval($_GET["id"] ?? 0);
        if ($asignacion->id <= 0 || $asignacion->buscar() === null) {
            json_respuesta(404, [
                "error" => "not_found",
                "message" => "La asignación no existe."
            ]);
            break;
        }
        $asignacion->profesor_id = validar_entero_positivo($datos, "profesor_id") ?? 0;
        $asignacion->grado       = validar_campo($datos, "grado", 50);
        $asignacion->materia     = validar_campo($datos, "materia", 100);

        if ($asignacion->profesor_id <= 0 ||
            $asignacion->grado === null || $asignacion->materia === null) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "Profesor, grado y materia son obligatorios."
            ]);
            break;
        }
        if (!$asignacion->profesor_existe()) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "El profesor indicado no existe."
            ]);
            break;
        }
        if (!$asignacion->actualizar()) {
            json_respuesta(400, [
                "error" => "update_failed",
                "message" => "No se pudo actualizar la asignación."
            ]);
            break;
        }
        json_respuesta(200, $asignacion->buscar() ?? []);
        break;

    case "DELETE":
        csrf_validar();
        $asignacion->id = intval($_GET["id"] ?? 0);
        if ($asignacion->id <= 0 || $asignacion->buscar() === null) {
            json_respuesta(404, [
                "error" => "not_found",
                "message" => "La asignación no existe."
            ]);
            break;
        }
        if (!$asignacion->eliminar()) {
            json_respuesta(400, [
                "error" => "delete_failed",
                "message" => "No se pudo eliminar la asignación."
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
