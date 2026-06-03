<?php

function crearCita($conexion, $id_paciente, $id_creador, $fecha, $hora)
{
    $sql = "CALL sp_crear_cita(?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iiss",
        $id_paciente,
        $id_creador,
        $fecha,
        $hora
    );

    return mysqli_stmt_execute($stmt);
}