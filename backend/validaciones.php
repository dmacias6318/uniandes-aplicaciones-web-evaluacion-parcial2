<?php

function validar_campo(?array $datos, string $campo, int $max): ?string
{
    $valor = $datos[$campo] ?? null;
    if (!is_string($valor)) return null;
    $valor = trim($valor);
    if ($valor === "" || mb_strlen($valor) > $max) return null;
    return $valor;
}

function validar_correo(?array $datos): ?string
{
    $correo = validar_campo($datos, "email", 150);
    if ($correo === null) return null;
    return filter_var($correo, FILTER_VALIDATE_EMAIL) ? $correo : null;
}

function validar_fecha(?array $datos): ?string
{
    $fecha = validar_campo($datos, "fecha_nacimiento", 10);
    if ($fecha === null) return null;
    $d = DateTime::createFromFormat("Y-m-d", $fecha);
    if ($d === false || $d->format("Y-m-d") !== $fecha) return null;
    return $fecha;
}

function validar_entero_positivo(?array $datos, string $campo): ?int
{
    $valor = $datos[$campo] ?? null;
    if (!is_int($valor) && !is_string($valor)) return null;
    $entero = filter_var($valor, FILTER_VALIDATE_INT);
    if ($entero === false || $entero === null || $entero <= 0) return null;
    return (int) $entero;
}
