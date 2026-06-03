<?php

function obtenerDoctores($conexion)
{
    $sql = "SELECT id_usuario, nombre_completo 
            FROM usuarios 
            WHERE tipo_usuario = 'doctor'";

    $result = mysqli_query($conexion, $sql);

    return $result;
}