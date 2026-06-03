<!-- HEADER -->

<header class="cabeza">

    <a href="/proyecto_para_web/Inicio/index.php">
        <img class="logo"
        id="logo"
        src="/proyecto_para_web/Inicio/assets/img/logo.png"
        alt="#">
    </a>

    <nav class="menu">

        <a href="#"
        onclick="AbrirModalLogin()">
            Iniciar sesión
        </a>

        <a href="/proyecto_para_web/Inicio/Modulos/Public/Sucursales.php">
            Sucursales
        </a>

        <a href="/proyecto_para_web/Inicio/Modulos/Public/Informacion.php">
            Información
        </a>

    </nav>

</header>

<!-- MODAL LOGIN -->

<div id="modalLogin" class="modal">

    <div class="modal-contenido">

        <span class="cerrar"
        onclick="CerrarModalLogin()">
            X
        </span>

        <h2>Iniciar sesión</h2>

        <form id="formulario_login">

            <p>Correo electrónico</p>

            <input type="email"
            id="correo"
            placeholder="Correo electrónico"
            required>

            <p>Contraseña</p>

            <input type="password"
            id="pwd"
            placeholder="Contraseña"
            required>

            <br><br>

            <input type="submit"
            value="Iniciar sesión"
            class="btn-iniciar_secion">

        </form>

    </div>

</div>

<!-- JS                                      -->

<script src="/proyecto_para_web/Inicio/assets/js/header_publico.js"></script>

<script src="/proyecto_para_web/Inicio/assets/js/autenticacion.js"></script>