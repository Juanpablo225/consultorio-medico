<?php

session_start();

if(!isset($_SESSION["usuario"]))
{
    header(
    "Location: /proyecto_para_web/Inicio/index.php"
    );

    exit();
}