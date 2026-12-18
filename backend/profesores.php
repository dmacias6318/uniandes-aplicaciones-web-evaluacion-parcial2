<?php

require_once __DIR__ . "/cors.php";
require_once __DIR__ . "/sesion.php";
require_once __DIR__ . "/conexion.php";
require_once __DIR__ . "/validaciones.php";
require_once __DIR__ . "/profesor.php";

cors_headers();
header("Content-Type: application/json; charset=UTF-8");

bd_inicializar();
sesion_iniciar();
sesion_requerida();

$metodo = $_SERVER["REQUEST_METHOD"];
$datos = json_decode(file_get_contents("php://input") ?: "", true);

$profesor = new Profesor();
if (!$profesor->conectado()) {
    json_respuesta(503, [
        "error" => "service_unavailable",
        "message" => "No se pudo conectar con la base de datos."
    ]);
    exit();
}

switch ($metodo) {
    case "GET":
        $profesor->id = intval($_GET["id"] ?? 0);
        if ($profesor->id > 0) {
            $fila = $profesor->buscar();
            if ($fila === null) {
                json_respuesta(404, [
                    "error" => "not_found",
                    "message" => "El profesor no existe."
                ]);
                break;
            }
            json_respuesta(200, $fila);
        } else {
            $lista = $profesor->listar();
            json_respuesta(200, $lista ?? []);
        }
        break;

    case "POST":
        csrf_validar();
        $profesor->nombre       = validar_campo($datos, "nombre", 100);
        $profesor->apellido     = validar_campo($datos, "apellido", 100);
        $profesor->especialidad = validar_campo($datos, "especialidad", 100);
        $profesor->email        = validar_correo($datos);

        if ($profesor->nombre === null || $profesor->apellido === null ||
            $profesor->especialidad === null || $profesor->email === null) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "Nombre, apellido, especialidad y email (con formato válido) son obligatorios."
            ]);
            break;
        }

        if (!$profesor->insertar()) {
            if ($profesor->ultimo_error() === 1062) {
                json_respuesta(409, [
                    "error" => "duplicate_email",
                    "message" => "El email ya está registrado en otro profesor."
                ]);
                break;
            }
            json_respuesta(400, [
                "error" => "insert_failed",
                "message" => "No se pudo guardar el profesor."
            ]);
            break;
        }
        $profesor->id = $profesor->conexion_id();
        $fila = $profesor->buscar();
        json_respuesta(201, $fila ?? []);
        break;

    case "PUT":
        csrf_validar();
        $profesor->id = intval($_GET["id"] ?? 0);
        if ($profesor->id <= 0 || $profesor->buscar() === null) {
            json_respuesta(404, [
                "error" => "not_found",
                "message" => "El profesor no existe."
            ]);
            break;
        }
        $profesor->nombre       = validar_campo($datos, "nombre", 100);
        $profesor->apellido     = validar_campo($datos, "apellido", 100);
        $profesor->especialidad = validar_campo($datos, "especialidad", 100);
        $profesor->email        = validar_correo($datos);

        if ($profesor->nombre === null || $profesor->apellido === null ||
            $profesor->especialidad === null || $profesor->email === null) {
            json_respuesta(400, [
                "error" => "invalid_request",
                "message" => "Nombre, apellido, especialidad y email (con formato válido) son obligatorios."
            ]);
            break;
        }
        if (!$profesor->actualizar()) {
            if ($profesor->ultimo_error() === 1062) {
                json_respuesta(409, [
                    "error" => "duplicate_email",
                    "message" => "El email ya está registrado en otro profesor."
                ]);
                break;
            }
            json_respuesta(400, [
                "error" => "update_failed",
                "message" => "No se pudo actualizar el profesor."
            ]);
            break;
        }
        json_respuesta(200, $profesor->buscar() ?? []);
        break;

    case "DELETE":
        csrf_validar();
        $profesor->id = intval($_GET["id"] ?? 0);
        if ($profesor->id <= 0 || $profesor->buscar() === null) {
            json_respuesta(404, [
                "error" => "not_found",
                "message" => "El profesor no existe."
            ]);
            break;
        }
        if (!$profesor->eliminar()) {
            json_respuesta(400, [
                "error" => "delete_failed",
                "message" => "No se pudo eliminar el profesor. Si tiene asignaciones, elimínalas primero."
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
