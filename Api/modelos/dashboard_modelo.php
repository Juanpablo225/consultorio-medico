<?php

function obtenerPacientesDoctor($conexion, $id_doctor)
{
    $sql = "
    SELECT
        u.nombre_completo,
        u.telefono1,
        c.fecha,
        c.hora
    FROM pacientes p

    INNER JOIN usuarios u
        ON u.id_usuario = p.id_paciente

    LEFT JOIN citas c
        ON c.id_paciente = p.id_paciente

    WHERE p.id_doctor = ?

    ORDER BY c.fecha ASC, c.hora ASC
    ";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_doctor);

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}