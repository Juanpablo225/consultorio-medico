<?php

require_once __DIR__ . "/../config/conexion.php";

header("Content-Type: application/json");

$id = $_POST["id_usuario"] ?? null;

if(!$id)
{
    echo json_encode([
        "status" => "error"
    ]);
    exit;
}

$sql = "DELETE FROM usuarios
WHERE id_usuario=?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

$ok = mysqli_stmt_execute($stmt);

echo json_encode([
    "status" => $ok ? "ok" : "error"
]);