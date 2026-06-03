<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/citasacciones_modelo.php";

header("Content-Type: application/json");

$buscar = $_GET["buscar"] ?? "";
$consultorio = $_GET["consultorio"] ?? "";

$data = obtenerCitasAcciones($conexion, $buscar, $consultorio);

$resultado = [];

while($row = mysqli_fetch_assoc($data))
{
    $resultado[] = $row;
}

echo json_encode($resultado);