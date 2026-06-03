<?php

session_start();

if(!isset($_SESSION["usuario"]))
{
    header("Location: /proyecto_para_web/Inicio/index.php");
    exit();
}

require_once __DIR__ . "/../../../Api/config/conexion.php";
require_once __DIR__ . "/../../../Api/modelos/historial_citas_modelo.php";

$id_paciente = $_SESSION["usuario"]["id_usuario"];

$citas = obtenerHistorialPaciente($conexion, $id_paciente);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard paciente</title>

<link rel="stylesheet" href="../../assets/Css/header_priv.css">

<link rel="stylesheet" href="../../assets/Css/Dashboard_Paciente.css">

</head>

<body>

<?php include("../../assets/header_paciente.php"); ?>

<main class="fondo">

<h1 class="titulo">Historial de citas médicas</h1>

<div class="tabla-container">

<table class="tabla_historial">

<thead>

<tr>
<th>Paciente</th>
<th>Fecha de cita</th>
<th>Hora asignada</th>
<th>Estado</th>
</tr>

</thead>

<tbody>

<?php while($fila = mysqli_fetch_assoc($citas)) { ?>

<tr>

<td>
<?= $fila["nombre_completo"] ?>
</td>

<td>
<?= $fila["fecha"] ?>
</td>

<td>
<?= $fila["hora"] ?>
</td>

<td>

<?php
echo $fila["descripcion"]
? $fila["descripcion"]
: "Pendiente";
?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</main>

</body>
</html>