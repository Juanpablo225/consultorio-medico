<?php

require_once __DIR__ . "/../config/conexion.php";

$correo = $_POST["correo"];

$sql = "SELECT id_usuario FROM usuarios WHERE correo = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0)
{
    echo json_encode(["existe" => true]);
}
else
{
    echo json_encode(["existe" => false]);
}