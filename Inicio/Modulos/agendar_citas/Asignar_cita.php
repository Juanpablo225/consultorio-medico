<?php

require_once __DIR__ . "/../../../Api/middlewares/auth.php";
require_once __DIR__ . "/../../../Api/config/conexion.php";
require_once __DIR__ . "/../../../Api/modelos/pacientes_modelo.php";

$buscar = $_GET["buscar"] ?? "";
$consultorio = $_GET["consultorio"] ?? "";

$pacientes = obtenerPacientes($conexion, $buscar, $consultorio);

?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Asignar cita</title>

<link rel="stylesheet" href="../../assets/Css/header_priv.css">
<link rel="stylesheet" href="../../assets/Css/modal.css">
<link rel="stylesheet" href="../../assets/Css/asignar_cita.css">
</head>

<body>

<?php include("../../assets/header_doctor_enfermera.php"); ?>

<main class="contenedor_citas">

<!-- ================= FILTRO ================= -->
<form method="GET">

<div class="busqueda">

<input type="search" name="buscar" placeholder="Buscar paciente" value="<?= $buscar ?>">

<select name="consultorio">
    <option value="">Todos</option>
    <option value="Tijuana" <?= $consultorio=="Tijuana" ? "selected" : "" ?>>Tijuana</option>
    <option value="Sinaloa" <?= $consultorio=="Sinaloa" ? "selected" : "" ?>>Sinaloa</option>
    <option value="Sonora" <?= $consultorio=="Sonora" ? "selected" : "" ?>>Sonora</option>
</select>

<button type="submit">Aplicar</button>

</div>

</form>

<!-- ================= TABLA ================= -->
<div class="tabla-contenedor">

<table class="tabla">

<thead>
<tr>
<th>Nombre</th>
<th>Consultorio</th>
<th>Doctor</th>
<th>Acción</th>
</tr>
</thead>

<tbody>

<?php while($fila = mysqli_fetch_assoc($pacientes)) { ?>

<tr>

<td><?= $fila["paciente"] ?></td>
<td><?= $fila["consultorio_asignado"] ?></td>

<td>
<?= $fila["doctor_nombre"] ?? "Sin doctor" ?>
</td>

<td>

<button type="button"
onclick="abrirModal(
<?= (int)$fila['id_usuario'] ?>,
<?= !empty($fila['id_doctor']) ? 1 : 0 ?>,
'<?= addslashes($fila["doctor_nombre"] ?? "") ?>'
)">
Agendar
</button>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</main>

<!-- ================= MODAL ================= -->
<div id="modalCita" class="modal">

<div class="modal-contenido">

<span class="cerrar" onclick="cerrarModal()">X</span>

<h2>Asignar cita</h2>

<form onsubmit="return false;">

<input type="hidden" id="id_paciente">

<label>Doctor</label>
<select id="doctor_select"></select>

<br><br>

<label>Fecha</label>
<input type="date" id="fecha">

<br><br>

<label>Hora</label>
<input type="time" id="hora">

<br><br>

<button type="button" onclick="guardarCita()">Aceptar</button>
<button type="button" onclick="cerrarModal()">Cancelar</button>

</form>

</div>

</div>

<!-- ================= JS ================= -->
<script src="/proyecto_para_web/Inicio/assets/js/asignar_cita.js"></script>

</body>
</html>