<?php

function obtenerPacientes($conexion, $buscar, $consultorio)
{
    $sql = "
    SELECT
        u.id_usuario,
        u.nombre_completo AS paciente,
        u.consultorio_asignado,

        p.id_doctor,

        d.nombre_completo AS doctor_nombre

    FROM usuarios u

    LEFT JOIN pacientes p
        ON u.id_usuario = p.id_paciente

    LEFT JOIN usuarios d
        ON p.id_doctor = d.id_usuario

    WHERE u.tipo_usuario = 'paciente'

    AND (
        u.nombre_completo LIKE CONCAT('%', ?, '%')
    )

    AND (
        ? = ''
        OR u.consultorio_asignado = ?
    )

    ORDER BY u.nombre_completo ASC
    ";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $buscar,
        $consultorio,
        $consultorio
    );

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}