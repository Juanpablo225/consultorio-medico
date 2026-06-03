<?php

require_once __DIR__ .
"/../config/conexion.php";

require_once __DIR__ .
"/../modelos/crear_usuario_modelo.php";

class CrearUsuarioControlador
{
    public function crear()
    {
        global $conexion;

        if($_SERVER["REQUEST_METHOD"] == "POST")
        {
            $nombre = $_POST["nombre"];
            $correo = $_POST["correo"];
            $contrasena = $_POST["contrasena"];

            $fecha =
            $_POST["Fecha_de_nacimiento"];

            $telefono1 =
            $_POST["telefono1"];

            $telefono2 =
            $_POST["telefono2"];

            $sexo =
            $_POST["sexo"];

            $tipo =
            $_POST["tipo_usuario"];

            $consultorio =
            $_POST["consultorio"];

            $resultado = crearUsuario(

                $conexion,
                $nombre,
                $correo,
                $contrasena,
                $fecha,
                $telefono1,
                $telefono2,
                $sexo,
                $tipo,
                $consultorio
            );

            if($resultado)
            {
                echo "
                <script>
                alert('Usuario creado');

                window.location.href =
                '/proyecto_para_web/Inicio/Modulos/dashboard/Dashboard_Doctor.php';
                </script>
                ";
            }
            else
            {
                echo "Error al crear usuario";
            }
        }
    }
}