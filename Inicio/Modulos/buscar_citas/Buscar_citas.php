<?php
require_once __DIR__ . "/../../../Api/middlewares/auth.php";
$usuario = $_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar pacientes</title>

    <link rel="stylesheet" href="../../assets/Css/header_priv.css">
    <link rel="stylesheet" href="../../assets/Css/buscar.css">
</head>

<body>

<?php include("../../assets/header_doctor_enfermera.php"); ?>

<main>

<!-- ================= FILTROS ================= -->
<div class="busqueda">

    <label>Buscar</label>
    <input type="search" id="buscar" placeholder="Buscar paciente">

    <label>Consultorio</label>
    <select id="consultorio">
        <option value="">Todos</option>
        <option value="Tijuana">Tijuana</option>
        <option value="Sinaloa">Sinaloa</option>
        <option value="Sonora">Sonora</option>
    </select>

    <button type="button" onclick="buscarPacientes()">Aplicar</button>

</div>

<!-- ================= TABLA ================= -->
<div class="tabla-container">

<table class="tabla">

<thead>
<tr>
    <th>Nombre</th>
    <th>Consultorio</th>
    <th>Próxima cita</th>
    <th>Contacto</th>
    <th>Acciones</th>
</tr>
</thead>

<tbody id="tablaPacientes"></tbody>

</table>

</div>

</main>

<!-- ================= MODAL USUARIO ================= -->
<div id="modalUsuario" class="modal" style="display:none;">

<div class="modal-contenido">

    <h3>Editar usuario</h3>

    <input type="hidden" id="edit_id_usuario">

    <label>Nombre completo</label>
    <input type="text" id="edit_nombre">

    <label>Correo</label>
    <input type="email" id="edit_correo">

    <label>Teléfono 1</label>
    <input type="text" id="edit_tel1">

    <label>Teléfono 2</label>
    <input type="text" id="edit_tel2">

    <label>Consultorio</label>
    <select id="edit_consultorio">
        <option value="Tijuana">Tijuana</option>
        <option value="Sinaloa">Sinaloa</option>
        <option value="Sonora">Sonora</option>
    </select>

    <label>Tipo usuario</label>
    <select id="edit_tipo_usuario">
        <option value="paciente">Paciente</option>
        <option value="doctor">Doctor</option>
        <option value="enfermera">Enfermera</option>
    </select>

    <button onclick="guardarUsuario()">Guardar</button>
    <button onclick="cerrarModalUsuario()">Cancelar</button>

</div>

</div>

<!-- ================= MODAL CITA ================= -->
<div id="modalCita" class="modal" style="display:none;">

<div class="modal-contenido">

    <h3>Gestionar cita</h3>

    <input type="hidden" id="id_cita">

    <button onclick="confirmarCita()">Confirmar</button>
    <button onclick="cancelarCita()">Cancelar cita</button>
    <button onclick="cerrarModalCita()">Cerrar</button>

</div>

</div>

<!-- ================= MODAL ELIMINAR ================= -->
<div id="modalEliminar" class="modal" style="display:none;">

<div class="modal-contenido">

    <h3>Eliminar paciente</h3>

    <p>¿Seguro que deseas eliminar este usuario?</p>

    <input type="hidden" id="delete_id_usuario">

    <button style="background:red;color:white;" onclick="eliminarUsuario()">Eliminar</button>
    <button onclick="cerrarModalEliminar()">Cancelar</button>

</div>

</div>


<script src="/proyecto_para_web/Inicio/assets/js/buscar_citasacciones.js"></script>

</body>
</html>