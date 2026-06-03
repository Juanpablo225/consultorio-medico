<?php

session_start();

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/dashboard_modelo.php";

header("Content-Type: application/json");

$id_doctor = $_SESSION["usuario"]["id_usuario"];

$data = obtenerPacientesDoctor($conexion, $id_doctor);

$resultado = [];

while($row = mysqli_fetch_assoc($data))
{
    $resultado[] = $row;
}

echo json_encode($resultado);