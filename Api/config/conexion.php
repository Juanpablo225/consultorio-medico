<?php

$conexion = mysqli_connect(
    "127.0.0.1:3307",
    "root",
    "",
    "consultorio"
);

if(!$conexion)
{
    die("Error de conexión");
}