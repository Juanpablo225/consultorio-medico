<?php

require_once
__DIR__ .
"/../../../Api/middlewares/auth.php";

$usuario =
$_SESSION["usuario"];

require_once __DIR__ . "/../../../Api/config/conexion.php";
require_once __DIR__ . "/../../../Api/modelos/citas_modelo.php";

$id_doctor = $_SESSION["usuario"]["id_usuario"];

$citas = obtenerCitasDoctor($conexion, $id_doctor);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Dashboard Doctor</title>

    <link rel="stylesheet"
    href="../../assets/Css/header_priv.css">

    <link rel="stylesheet"
    href="../../assets/Css/Dashboard_Doctor.css">

</head>

<body>

<!-- menu -->
<?php
include("../../assets/header_doctor_enfermera.php");
?>



<h1 class="titulo">
    Pacientes asignados para el Doctor:  <?php echo $_SESSION["usuario"]["nombre_completo"]; ?>
</h1>

<main class="fondo">

    <div class="tabla-container">

        <table class="tabla">

            <thead class="encabezado">

                <tr>
                    <th>Nombre</th>
                    <th>Cita asignada</th>
                    <th>Hora asignada</th>
                    <th>Contacto</th>
                </tr>

            </thead>

   <tbody class="fila">

<?php while($row = mysqli_fetch_assoc($citas)) { ?>

<tr>

    <td><?php echo $row["paciente"]; ?></td>

    <td><?php echo $row["fecha"]; ?></td>

    <td><?php echo $row["hora"]; ?></td>

    <td><?php echo $row["telefono1"]; ?></td>

</tr>

<?php } ?>

</tbody>

        </table>

    </div>

</main>

</body>
</html>