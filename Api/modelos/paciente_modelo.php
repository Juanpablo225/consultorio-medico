<?php

function obtenerPacientes($conexion, $buscar, $consultorio)
{
    $sql = "CALL sp_obtener_pacientes(?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "ss", $buscar, $consultorio);

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    mysqli_stmt_close($stmt);

    return $resultado;
}

function asignarDoctor($conexion, $id_paciente, $id_doctor)
{
    $sql = "
    INSERT INTO pacientes(
        id_paciente,
        id_doctor
    )
    VALUES(?, ?)

    ON DUPLICATE KEY UPDATE
    id_doctor = VALUES(id_doctor)
    ";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $id_paciente,
        $id_doctor
    );

    return mysqli_stmt_execute($stmt);
}