<?php

require_once
__DIR__ .
"/../../../Api/middlewares/auth.php";

$usuario =
$_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo usuario</title>
     <link rel="stylesheet" href="../../assets/Css/header_priv.css">
      <link rel="stylesheet" href="../../assets/Css/agregar_doctor.css">
</head>

<body>

 <!-- se agrega el menu doctor-enfermera-->
 <?php include("../../assets/header_doctor_enfermera.php"); 
 
 ?>
<h2>Crear Usuario</h2>
<main class="nuevo_usuario" id="nuevo_usuario">



<form id="formulario_usuario">
<div class="parte1">
<label>Nombre Completo:</label>
    <input type="text" id="nombre" required>

    <br><br>

    <label>Correo:</label>
    <input type="email" id="correo" required>

    <br><br>

    <label>Contraseña:</label>
    <input type="password" id="contrasena" required>

    <br><br>

    <label>Teléfono 1:</label>
    <input type="tel" id="telefono1" required>

    <br><br>
<label>Teléfono 2:</label>
    <input type="tel" id="telefono2">

    <br><br>

    <label>Fecha de nacimiento:</label>
    <input type="date" id="fecha" required>

    <br><br>
</div>
    
<div class="parte2">


 

    <label>Sexo:</label>
    <select id="sexo" required>
        <option value="">Seleccione</option>
        <option value="Masculino">Masculino</option>
        <option value="Femenino">Femenino</option>
        <option value="Otro">Otro</option>
    </select>

    <br><br>

    <label>Consultorio:</label>
    <select id="consultorio" required>
        <option value="">Seleccione</option>
        <option value="Tijuana">tijuana</option>
        <option value="sinaloa">sinaloa</option>
        <option value="sonora">sonora</option>
    </select>

    <br><br>

    <label>Tipo de usuario:</label>
    <select id="tipo_usuario" required>
        <option value="">Seleccione</option>
        <option value="doctor">Doctor</option>
        <option value="enfermera">Enfermera</option>
        <option value="paciente">Paciente</option>
    </select>

    <br><br>

    <button type="reset">Cancelar</button>
    <button type="submit">Guardar</button>

</div>
   

</form>

</main>
</body>

<script src="/proyecto_para_web/Inicio/assets/js/asignar_cita.js"></script>
<script src="/proyecto_para_web/Inicio/assets/js/crear_usuario.js"></script>

</html>
