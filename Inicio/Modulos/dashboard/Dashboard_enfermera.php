<?php

require_once __DIR__ . "/../../../Api/middlewares/auth.php";
require_once __DIR__ . "/../../../Api/config/conexion.php";
require_once __DIR__ . "/../../../Api/modelos/citas_modelo.php";

$citas = obtenerTodasLasCitas($conexion);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Enfermera</title>

    <link rel="stylesheet" href="../../assets/Css/header_priv.css">
   
    <link rel="stylesheet" href="../../assets/Css/Dashboard_enfemera.css">
</head>

<body>

<?php include(__DIR__ . "/../../assets/header_enfermera.php"); ?>

<h1 class="titulo">Citas médicas</h1>

<main class="fondo">

<table class="tabla">

    <thead>
        <tr>
            <th>Paciente</th>
            <th>Fecha</th>
            <th>Hora</th>
        </tr>
    </thead>

    <tbody>

    <?php while($row = mysqli_fetch_assoc($citas)) { ?>

        <tr>
            <td><?= $row["paciente"] ?></td>
            <td><?= $row["fecha"] ?></td>
            <td><?= $row["hora"] ?></td>
        </tr>

    <?php } ?>

    </tbody>

</table>

</main>

</body>
</html>