<?php

session_start();

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/paciente_modelo.php";

header("Content-Type: application/json");

$id_paciente = $_POST["id_paciente"] ?? null;
$id_doctor = $_POST["id_doctor"] ?? null;

if(!$id_paciente || !$id_doctor)
{
    echo json_encode([
        "status" => "error",
        "msg" => "Faltan datos"
    ]);
    exit;
}

$ok = asignarDoctor($conexion, $id_paciente, $id_doctor);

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