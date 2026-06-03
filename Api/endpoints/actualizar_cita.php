<?php

require_once __DIR__ . "/../config/conexion.php";

header("Content-Type: application/json");

$id_cita = $_POST["id_cita"] ?? null;
$estado = $_POST["estado"] ?? "";

if(!$id_cita)
{
    echo json_encode([
        "status" => "error"
    ]);
    exit;
}

$sql = "UPDATE citas
SET descripcion=?
WHERE id_cita=?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "si",
    $estado,
    $id_cita
);

$ok = mysqli_stmt_execute($stmt);

echo json_encode([
    "status" => $ok ? "ok" : "error"
]);