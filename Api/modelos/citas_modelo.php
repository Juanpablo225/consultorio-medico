<?php


function crearCita(
    $conexion,
    $id_paciente,
    $id_creador,
    $fecha,
    $hora,
    $descripcion
)
{
    $sql = "CALL sp_crear_cita(?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iisss",
        $id_paciente,
        $id_creador,
        $fecha,
        $hora,
        $descripcion
    );

    return mysqli_stmt_execute($stmt);
}

function obtenerCitasDoctor($conexion, $id_doctor)
{
    $sql = "CALL sp_citas_doctor(?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_doctor);

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}


function obtenerTodasLasCitas($conexion)
{
    $sql = "
    SELECT
        u.nombre_completo AS paciente,
        c.fecha,
        c.hora
    FROM citas c
    INNER JOIN usuarios u
        ON u.id_usuario = c.id_paciente
    ORDER BY c.fecha DESC, c.hora DESC
    ";

    $res = mysqli_query($conexion, $sql);

    if(!$res){
        die(mysqli_error($conexion));
    }

    return $res;
}