<?php

function loginUsuario(
    $conexion,
    $correo,
    $pwd
)
{
    $sql = "CALL login_usuario(?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $correo,
        $pwd
    );

    mysqli_stmt_execute($stmt);

    $resultado =
    mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($resultado);
}