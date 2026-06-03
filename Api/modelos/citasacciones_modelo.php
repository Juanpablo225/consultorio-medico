<?php

function obtenerCitasAcciones($conexion, $buscar = "", $consultorio = "")
{
    $sql = "
    SELECT 
        u.id_usuario,
        u.nombre_completo AS paciente,
        u.correo,
        u.telefono1,
        u.consultorio_asignado,

        (
            SELECT c.fecha
            FROM citas c
            WHERE c.id_paciente = u.id_usuario
            ORDER BY c.fecha DESC
            LIMIT 1
        ) AS proxima_cita,

        (
            SELECT c.id_cita
            FROM citas c
            WHERE c.id_paciente = u.id_usuario
            ORDER BY c.fecha DESC
            LIMIT 1
        ) AS id_cita

    FROM usuarios u
    WHERE 1=1
    ";

    if($buscar != "")
    {
        $sql .= " AND u.nombre_completo LIKE '%$buscar%'";
    }

    if($consultorio != "")
    {
        $sql .= " AND u.consultorio_asignado = '$consultorio'";
    }

    return mysqli_query($conexion, $sql);
}