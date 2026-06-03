document.addEventListener("DOMContentLoaded", function () {
    buscarPacientes();
});

/* =========================
   BUSCAR PACIENTES
========================= */
function buscarPacientes()
{
    let buscar = document.getElementById("buscar").value;
    let consultorio = document.getElementById("consultorio").value;

    fetch(`/proyecto_para_web/Api/endpoints/buscar_pacientes.php?buscar=${buscar}&consultorio=${consultorio}`)
    .then(res => res.json())
    .then(data => {

        let tabla = document.getElementById("tablaPacientes");
        tabla.innerHTML = "";

        data.forEach(p => {

            tabla.innerHTML += `
                <tr>

                    <td>${p.paciente}</td>
                    <td>${p.consultorio_asignado}</td>
                    <td>${p.proxima_cita ?? "Sin cita"}</td>
                    <td>${p.telefono ?? ""}</td>

                    <td>

    <button class="btn-editar btn-usuario"
        data-id="${p.id_usuario}">
         Usuario
    </button>

    <button class="btn-cita"
        data-id="${p.id_cita ?? 0}">
         Cita
    </button>

    <button class="btn-eliminar"
        data-id="${p.id_usuario}">
         Eliminar
    </button>

</td>

                    </td>

                </tr>
            `;
        });

    });
}

/* =========================
   MODAL USUARIO
========================= */
function abrirModalUsuario(id, nombre, correo, telefono, consultorio)
{
    document.getElementById("modalUsuario").style.display = "flex";

    document.getElementById("edit_id_usuario").value = id;
    document.getElementById("edit_nombre").value = nombre || "";
    document.getElementById("edit_correo").value = correo || "";
    document.getElementById("edit_tel1").value = telefono || "";
    document.getElementById("edit_tel2").value = "";
    document.getElementById("edit_consultorio").value = consultorio || "";
}

function cerrarModalUsuario()
{
    document.getElementById("modalUsuario").style.display = "none";
}

/* =========================
   GUARDAR USUARIO
========================= */
function guardarUsuario()
{
    let datos = new URLSearchParams();

    datos.append("id_usuario", document.getElementById("edit_id_usuario").value);
    datos.append("nombre", document.getElementById("edit_nombre").value);
    datos.append("correo", document.getElementById("edit_correo").value);
    datos.append("tel1", document.getElementById("edit_tel1").value);
    datos.append("tel2", document.getElementById("edit_tel2").value);
    datos.append("consultorio", document.getElementById("edit_consultorio").value);
    datos.append("tipo_usuario", document.getElementById("edit_tipo_usuario").value);

    fetch("/proyecto_para_web/Api/endpoints/editar_usuario.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        if(data.status === "ok")
        {
            alert("Usuario actualizado");
            cerrarModalUsuario();
            buscarPacientes();
        }
    });
}

/* =========================
   MODAL CITA
========================= */
function abrirModalCita(idCita)
{
    if(idCita === 0)
    {
        alert("Sin cita");
        return;
    }

    document.getElementById("modalCita").style.display = "flex";
    document.getElementById("id_cita").value = idCita;
}

function cerrarModalCita()
{
    document.getElementById("modalCita").style.display = "none";
}

/* =========================
   CITA
========================= */
function confirmarCita()
{
    let datos = new URLSearchParams();
    datos.append("id_cita", document.getElementById("id_cita").value);
    datos.append("estado", "confirmada");

    fetch("/proyecto_para_web/Api/endpoints/actualizar_cita.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        if(data.status === "ok")
        {
            alert("Cita confirmada");
            cerrarModalCita();
            buscarPacientes();
        }
    });
}

function cancelarCita()
{
    let datos = new URLSearchParams();
    datos.append("id_cita", document.getElementById("id_cita").value);
    datos.append("estado", "cancelada");

    fetch("/proyecto_para_web/Api/endpoints/actualizar_cita.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        if(data.status === "ok")
        {
            alert("Cita cancelada");
            cerrarModalCita();
            buscarPacientes();
        }
    });
}

/* =========================
   ELIMINAR PACIENTE
========================= */
function abrirModalEliminar(id)
{
    document.getElementById("modalEliminar").style.display = "flex";
    document.getElementById("delete_id_usuario").value = id;
}

function cerrarModalEliminar()
{
    document.getElementById("modalEliminar").style.display = "none";
}

function eliminarUsuario()
{
    let datos = new URLSearchParams();
    datos.append("id_usuario", document.getElementById("delete_id_usuario").value);

    fetch("/proyecto_para_web/Api/endpoints/eliminar_usuario.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        if(data.status === "ok")
        {
            alert("Paciente eliminado");
            cerrarModalEliminar();
            buscarPacientes();
        }
    });
}