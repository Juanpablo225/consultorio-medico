<?php

session_start();

require_once __DIR__ . "/../config/conexion.php";

require_once __DIR__ . "/../modelos/citas_modelo.php";
require_once __DIR__ . "/../modelos/paciente_modelo.php";

header("Content-Type: application/json");

$id_paciente = $_POST["id_paciente"] ?? null;
$id_doctor = $_POST["doctor"] ?? null;

$fecha = $_POST["fecha"] ?? null;
$hora = $_POST["hora"] ?? null;

$descripcion = "";

$id_creador = $_SESSION["usuario"]["id_usuario"] ?? null;

if(
    !$id_paciente ||
    !$id_doctor ||
    !$fecha ||
    !$hora
)
{
    echo json_encode([
        "status" => "error",
        "msg" => "faltan datos"
    ]);
    exit;
}

/* =========================
   ASIGNAR DOCTOR
========================= */

$doctor = asignarDoctor(
    $conexion,
    $id_paciente,
    $id_doctor
);

/* =========================
   CREAR CITA
========================= */

$cita = crearCita(
    $conexion,
    $id_paciente,
    $id_creador,
    $fecha,
    $hora,
    $descripcion
);

if($doctor && $cita)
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