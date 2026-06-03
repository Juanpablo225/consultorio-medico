console.log("JS CARGADO");

window.addEventListener("DOMContentLoaded", () => {
    buscarPacientes();
});

/* =========================
   BUSCAR PACIENTES
========================= */
window.buscarPacientes = function ()
{
    let buscar = document.getElementById("buscar").value;
    let consultorio = document.getElementById("consultorio").value;

    fetch(`/proyecto_para_web/Api/endpoints/buscar_citasacciones.php?buscar=${buscar}&consultorio=${consultorio}`)
    .then(res => res.json())
    .then(data => {

        let tabla = document.getElementById("tablaPacientes");
        tabla.innerHTML = "";

      data.forEach(p => {

    let nombre =
        String(p.paciente ?? "")
        .replace(/'/g, "")
        .replace(/"/g, "");

    let correo =
        String(p.correo ?? "")
        .replace(/'/g, "")
        .replace(/"/g, "");

    let telefono1 =
        String(p.telefono1 ?? "");

    let telefono2 =
        String(p.telefono2 ?? "");

    let consultorio =
        String(p.consultorio_asignado ?? "")
        .replace(/'/g, "")
        .replace(/"/g, "");

    tabla.innerHTML += `
    <tr>

        <td>${nombre}</td>

        <td>${consultorio}</td>

        <td>${p.proxima_cita ?? "Sin cita"}</td>

        <td>${telefono1}</td>

       <td>

    <button class="btn-editar btn-usuario"
        data-id="${p.id_usuario}">
        ✏️ Usuario
    </button>

    <button class="btn-cita"
        data-id="${p.id_cita ?? 0}">
        📅 Cita
    </button>

    <button class="btn-eliminar"
        data-id="${p.id_usuario}">
        🗑 Eliminar
    </button>

</td>

    </tr>
    `;
});

    });
};

/* =========================
   EVENTOS BOTONES
========================= */
document.addEventListener("click", function(e)
{
    /* ========= EDITAR USUARIO ========= */
    if(e.target.classList.contains("btn-usuario"))
    {
        let btn = e.target;

        abrirModalUsuario(
            btn.dataset.id,
            btn.dataset.nombre,
            btn.dataset.correo,
            btn.dataset.tel1,
            btn.dataset.tel2,
            btn.dataset.consultorio,
            btn.dataset.tipo
        );
    }

    /* ========= CITA ========= */
    if(e.target.classList.contains("btn-cita"))
    {
        abrirModalCita(e.target.dataset.id);
    }

    /* ========= ELIMINAR ========= */
    if(e.target.classList.contains("btn-eliminar"))
    {
        abrirModalEliminar(e.target.dataset.id);
    }
});

/* =========================
   MODAL USUARIO
========================= */
window.abrirModalUsuario = function(
    id,
    nombre,
    correo,
    tel1,
    tel2,
    consultorio,
    tipo
)
{
    document.getElementById("modalUsuario").style.display = "flex";

    document.getElementById("edit_id_usuario").value = id;
    document.getElementById("edit_nombre").value = nombre;
    document.getElementById("edit_correo").value = correo;
    document.getElementById("edit_tel1").value = tel1;
    document.getElementById("edit_tel2").value = tel2;
    document.getElementById("edit_consultorio").value = consultorio;
    document.getElementById("edit_tipo_usuario").value = tipo;
};

window.cerrarModalUsuario = function()
{
    document.getElementById("modalUsuario").style.display = "none";
};

/* =========================
   GUARDAR USUARIO
========================= */
window.guardarUsuario = function()
{
    let datos = new URLSearchParams();

    datos.append("id_usuario",
        document.getElementById("edit_id_usuario").value);

    datos.append("nombre_completo",
        document.getElementById("edit_nombre").value);

    datos.append("correo",
        document.getElementById("edit_correo").value);

    datos.append("telefono1",
        document.getElementById("edit_tel1").value);

    datos.append("telefono2",
        document.getElementById("edit_tel2").value);

    datos.append("consultorio_asignado",
        document.getElementById("edit_consultorio").value);

    datos.append("tipo_usuario",
        document.getElementById("edit_tipo_usuario").value);

    fetch("/proyecto_para_web/Api/endpoints/editar_usuario.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        alert("Usuario actualizado");

        cerrarModalUsuario();
        buscarPacientes();
    });
};

/* =========================
   MODAL CITA
========================= */
window.abrirModalCita = function(id)
{
    if(id == 0)
    {
        alert("Este paciente no tiene cita");
        return;
    }

    document.getElementById("modalCita").style.display = "flex";
    document.getElementById("id_cita").value = id;
};

window.cerrarModalCita = function()
{
    document.getElementById("modalCita").style.display = "none";
};

/* =========================
   CONFIRMAR CITA
========================= */
window.confirmarCita = function()
{
    let datos = new URLSearchParams();

    datos.append("id_cita",
        document.getElementById("id_cita").value);

    datos.append("estado", "confirmada");

    fetch("/proyecto_para_web/Api/endpoints/actualizar_cita.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        alert("Cita confirmada");

        cerrarModalCita();
        buscarPacientes();
    });
};

/* =========================
   CANCELAR CITA
========================= */
window.cancelarCita = function()
{
    let datos = new URLSearchParams();

    datos.append("id_cita",
        document.getElementById("id_cita").value);

    datos.append("estado", "cancelada");

    fetch("/proyecto_para_web/Api/endpoints/actualizar_cita.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        alert("Cita cancelada");

        cerrarModalCita();
        buscarPacientes();
    });
};

/* =========================
   MODAL ELIMINAR
========================= */
window.abrirModalEliminar = function(id)
{
    document.getElementById("modalEliminar").style.display = "flex";

    document.getElementById("delete_id_usuario").value = id;
};

window.cerrarModalEliminar = function()
{
    document.getElementById("modalEliminar").style.display = "none";
};

/* =========================
   ELIMINAR USUARIO
========================= */
window.eliminarUsuario = function()
{
    let datos = new URLSearchParams();

    datos.append(
        "id_usuario",
        document.getElementById("delete_id_usuario").value
    );

    fetch("/proyecto_para_web/Api/endpoints/eliminar_usuario.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        alert("Usuario eliminado");

        cerrarModalEliminar();
        buscarPacientes();
    });
};
document.addEventListener("click", function(e)
{
    console.log("CLICK DETECTADO");
});