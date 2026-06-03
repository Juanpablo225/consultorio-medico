 
   <?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

$nombre =
$_SESSION["usuario"]["nombre_completo"];

?>
 
 
<header class="cabeza">

    <!-- CHECKBOX OCULTO -->
    <input type="checkbox" id="menu-toggle">

    <!-- ICONO HAMBURGUESA -->
    <label for="menu-toggle" class="menu-icon">
        ☰
    </label>

    <nav class="menu">
        <a href="/proyecto_para_web/Inicio/Modulos/dashboard/Dashboard_Paciente.php" >Historial</a>
            <a href="/proyecto_para_web/Inicio/Modulos/Contacto/Contacto.php">Contacto</a>
            <a href="/proyecto_para_web/Api/endpoints/logout.php">cerrar secion</a>
    </nav>

    <div class="usuario-info">

        <span>

        <?php

        echo "paciente";

        ?>

        <?php echo $nombre; ?>

        </span>

    </div>

</header>
 
 
    
    
    
    
            