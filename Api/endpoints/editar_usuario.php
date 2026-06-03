<?php

require_once __DIR__ . "/../config/conexion.php";

header("Content-Type: application/json");

$id = $_POST["id_usuario"] ?? null;
$nombre = $_POST["nombre_completo"] ?? "";
$correo = $_POST["correo"] ?? "";
$telefono1 = $_POST["telefono1"] ?? "";
$telefono2 = $_POST["telefono2"] ?? "";
$consultorio = $_POST["consultorio_asignado"] ?? "";
$tipo = $_POST["tipo_usuario"] ?? "";

if(!$id)
{
    echo json_encode([
        "status" => "error",
        "msg" => "ID inválido"
    ]);
    exit;
}

$sql = "UPDATE usuarios
SET
nombre_completo=?,
correo=?,
telefono1=?,
telefono2=?,
consultorio_asignado=?,
tipo_usuario=?
WHERE id_usuario=?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $nombre,
    $correo,
    $telefono1,
    $telefono2,
    $consultorio,
    $tipo,
    $id
);

$ok = mysqli_stmt_execute($stmt);

echo json_encode([
    "status" => $ok ? "ok" : "error"
]);