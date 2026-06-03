<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/doctores_modelo.php";

$doctores = obtenerDoctores($conexion);

$data = [];

while($row = mysqli_fetch_assoc($doctores))
{
    $data[] = $row;
}

echo json_encode($data);