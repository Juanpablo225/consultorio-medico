<?php

require_once __DIR__ .
"/../config/conexion.php";

require_once __DIR__ .
"/../modelos/login_modelo.php";

class LoginControlador
{
    public function login()
    {
        global $conexion;

        if($_SERVER["REQUEST_METHOD"]
        == "POST")
        {
            $correo = $_POST["correo"];

            $pwd = $_POST["pwd"];

            $usuario = loginUsuario(
                $conexion,
                $correo,
                $pwd
            );

            if($usuario)
            {
                session_start();

                $_SESSION["usuario"]
                = $usuario;

                echo json_encode([
                    "status" => "ok",

                    "nombre" =>
                    $usuario["nombre_completo"],

                    "tipo" =>
                    $usuario["tipo_usuario"]
                ]);
            }
            else
            {
                echo json_encode([
                    "status" => "error"
                ]);
            }
        }
    }
}