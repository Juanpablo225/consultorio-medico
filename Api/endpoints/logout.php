<?php

session_start();

/* destruir variables */
session_unset();

/* destruir sesion */
session_destroy();

/* regresar al inicio */
header(
"Location: /proyecto_para_web/Inicio/index.php"
);

exit();