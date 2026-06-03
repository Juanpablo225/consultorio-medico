<?php

function obtenerHistorialPaciente($conexion, $id_paciente)
{
    $sql = "
    SELECT
        u.nombre_completo,
        c.fecha,
        c.hora,
        c.descripcion
    FROM citas c
    INNER JOIN usuarios u
        ON c.id_paciente = u.id_usuario
    WHERE c.id_paciente = ?
    ORDER BY c.fecha DESC, c.hora DESC
    ";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_paciente);

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}