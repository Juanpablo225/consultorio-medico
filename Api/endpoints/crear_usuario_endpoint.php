<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/crear_usuario_modelo.php";

header("Content-Type: application/json");

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$contrasena = $_POST["contrasena"];
$telefono1 = $_POST["telefono1"];
$telefono2 = $_POST["telefono2"];
$fecha = $_POST["fecha"];
$sexo = $_POST["sexo"];
$tipo = $_POST["tipo_usuario"];
$consultorio = $_POST["consultorio"];

$resultado = crearUsuario(
    $conexion,
    $nombre,
    $correo,
    $contrasena,
    $fecha,
    $telefono1,
    $telefono2,
    $sexo,
    $tipo,
    $consultorio
);

if($resultado)
{
    echo json_encode(["status" => "ok"]);
}
else
{
    echo json_encode(["status" => "error"]);
}