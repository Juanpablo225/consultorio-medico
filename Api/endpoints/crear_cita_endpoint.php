<?php

session_start();

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/citas_modelo.php";

header("Content-Type: application/json");

$id_paciente = $_POST["id_paciente"] ?? null;
$id_creador  = $_SESSION["usuario"]["id_usuario"] ?? null;
$fecha       = $_POST["fecha"] ?? null;
$hora        = $_POST["hora"] ?? null;
$descripcion = $_POST["descripcion"] ?? "";

if(!$id_paciente || !$fecha || !$hora)
{
    echo json_encode([
        "status" => "error",
        "msg" => "Faltan datos"
    ]);
    exit;
}

$ok = crearCita($conexion, $id_paciente, $id_creador, $fecha, $hora, $descripcion);

if($ok)
{
    echo json_encode([
        "status" => "ok"
    ]);
}
else
{
    echo json_encode([
        "status" => "error",
        "msg" => mysqli_error($conexion)
    ]);
}