<?php

function crearUsuario(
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
)
{
    $sql = "INSERT INTO usuarios
    (nombre_completo, correo, contrasena, fecha_nacimiento, telefono1, telefono2, sexo, tipo_usuario, consultorio_asignado)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "sssssssss",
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

    return $stmt->execute();
}