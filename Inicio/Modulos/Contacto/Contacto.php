<?php

require_once
__DIR__ .
"/../../../Api/middlewares/auth.php";

$usuario =
$_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
        <link rel="stylesheet" href="../../../Inicio/assets/Css/Sucursales.css">
       <link rel="stylesheet" href="../../assets/Css/header_priv.css"> 
       <link rel="stylesheet" href="../../../Inicio/assets/Css/contacto.css">
</head>
<body>

       <?php

include("../../assets/header_paciente.php");
?>



 <h1 class="titulo">Informacion de contacto</h1>
<main class="Sucursales">
   

    <!-- TARJETA 1 -->
    <div class="card">
        <figure>
            <img src="../../../Inicio/assets/img/tijuana.jpeg">
        </figure>

        <div class="Contenido">
            <h3>Sucursal Tijuana</h3>
            <p>
            Dirección: Zona Río, Tijuana <br>
            Teléfono: 664-123-4567 <br>
            Horario: 8 AM - 6 PM
        </p>

            <a href="#" onclick="AbrirModal('modal1')">
                Más información
            </a>
        </div>
    </div>

    <!-- TARJETA 2 -->
    <div class="card">
        <figure>
            <img src="../../../Inicio/assets/img/clinica2.png">
        </figure>

        <div class="Contenido">
            <h3>Sucursal Sonora</h3>
           <p>
            Dirección: Hermosillo, Sonora <br>
            Teléfono: 662-123-4567 <br>
            Horario: 9 AM - 5 PM
        </p>

            <a href="#" onclick="AbrirModal('modal2')">
                Más información
            </a>
        </div>
    </div>

    <!-- TARJETA 3 -->
    <div class="card">
        <figure>
            <img src="../../../Inicio/assets/img/clinica.png">
        </figure>

        <div class="Contenido">
            <h3>Sucursal Sinaloa</h3>

            <p>
                Dirección: Prol. Álvaro Obregón 1120-Norte,
                Gabriel Leyva, Chapultepec,
                80040 Culiacán Rosales
            </p>

            <a href="#" onclick="AbrirModal('modal3')">
                Más información
            </a>
        </div>
    </div>

</main>

<!---------------------------------------------------------->
<!-- MODAL 1 -->

<div id="modal1" class="modal">

    <div class="modal-contenido">

        <span class="cerrar" onclick="CerrarModal('modal1')">
            X
        </span>

        <h2>Sucursal Tijuana</h2>

        <p>
            Dirección: Zona Río, Tijuana <br>
            Teléfono: 664-123-4567 <br>
            Horario: 8 AM - 6 PM
        </p>
     </br>
       <a class="ligas" href="#"> Nuestro WhatsApp</a>
</br>
       <a  class="ligas"  href="#"> Nuestro correo electronico</a>
       </br>
    </div>


    </div>

</div>

<!---------------------------------------------------------->
<!-- MODAL 2 -->

<div id="modal2" class="modal">

    <div class="modal-contenido">

        <span class="cerrar" onclick="CerrarModal('modal2')">
            X
        </span>

        <h2>Sucursal Sonora</h2>

        <p>
            Dirección: Hermosillo, Sonora <br>
            Teléfono: 662-123-4567 <br>
            Horario: 9 AM - 5 PM
        </p>
       </br>
       <a class="ligas" href="#"> Nuestro WhatsApp</a>
</br>
       <a  class="ligas"  href="#"> Nuestro correo electronico</a>
       </br>
    </div>
    </div>

</div>

<!---------------------------------------------------------->
<!-- MODAL 3 -->

<div id="modal3" class="modal">

    <div class="modal-contenido">

        <span class="cerrar" onclick="CerrarModal('modal3')">
            X
        </span>

        <h2>Sucursal Sinaloa</h2>

        <p>
            Dirección: Culiacán Rosales <br>
            Teléfono: 667-123-4567 <br>
            Horario: 8 AM - 7 PM
        </p>
        </br>
       <a class="ligas" href="#"> Nuestro WhatsApp</a>
</br>
       <a  class="ligas"  href="#"> Nuestro correo electronico</a>
       </br>
    </div>

</div>

<script src="../../../Inicio/assets/js/sucursales.js"></script>




    
</body>
</html>