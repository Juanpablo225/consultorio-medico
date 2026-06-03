<?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

$nombre =
$_SESSION["usuario"]["nombre_completo"];

$tipo =
$_SESSION["usuario"]["tipo_usuario"];

?>

<header class="cabeza">

    <!-- CHECKBOX OCULTO -->
    <input type="checkbox" id="menu-toggle">

    <!-- ICONO HAMBURGUESA -->
    <label for="menu-toggle" class="menu-icon">
        ☰
    </label>

    <nav class="menu">
        <a href="/proyecto_para_web/Inicio/Modulos/dashboard/Dashboard_Doctor.php">Lista</a>
        <a href="/proyecto_para_web/Inicio/Modulos/crear_usuarios/Agregar_Doctor.php">Agregar</a>
        <a href="/proyecto_para_web/Inicio/Modulos/buscar_citas/Buscar_citas.php">Buscar</a>
        <a href="/proyecto_para_web/Inicio/Modulos/agendar_citas/Asignar_cita.php">Asignar cita</a>

        <a href="/proyecto_para_web/Api/endpoints/logout.php">Cerrar sesión </a>
    </nav>

    <div class="usuario-info">

        <span>

        <?php

        if($tipo == "doctor")
        {
            echo "Doctor: ";
        }

        else if($tipo == "enfermera")
        {
            echo "Enfermera: ";
        }

        ?>

        <?php echo $nombre; ?>

        </span>

    </div>

</header>