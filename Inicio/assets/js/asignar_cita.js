document.addEventListener("DOMContentLoaded", function () {
    cargarDoctores();
});

/* =========================
   DOCTORES
========================= */
function cargarDoctores()
{
    let select = document.getElementById("doctor_select");

    fetch("/proyecto_para_web/Api/endpoints/doctores_endpoint.php")
    .then(res => res.json())
    .then(data => {

        select.innerHTML = "<option value=''>Seleccione doctor</option>";

        data.forEach(doc => {

            let option = document.createElement("option");
            option.value = doc.id_usuario;
            option.textContent = doc.nombre_completo;

            select.appendChild(option);
        });
    });
}

/* =========================
   GUARDAR CITA
========================= */
function guardarCita()
{
    let idPaciente = document.getElementById("id_paciente").value;
    let idDoctor = document.getElementById("doctor_select").value;
    let fecha = document.getElementById("fecha").value;
    let hora = document.getElementById("hora").value;

    console.log("PACIENTE:", idPaciente);
    console.log("DOCTOR:", idDoctor);
    console.log("FECHA:", fecha);
    console.log("HORA:", hora);

    let datos = new URLSearchParams();

    datos.append("id_paciente", idPaciente);

    // 🔥 ESTA LÍNEA FALTABA
    datos.append("doctor", idDoctor);

    datos.append("fecha", fecha);
    datos.append("hora", hora);

    fetch("/proyecto_para_web/Api/endpoints/asignar_cita_endpoint.php", {

        method: "POST",
        body: datos

    })
    .then(res => res.text())
    .then(text => {

        console.log(text);

        let data = JSON.parse(text);

        if(data.status === "ok")
        {
            alert("Cita asignada correctamente");

            cerrarModal();

            location.reload();
        }
        else
        {
            alert(data.msg);
        }
    });
}




/* =========================
   MODAL
========================= */
function abrirModal(idPaciente, tieneDoctor, nombreDoctor)
{
    document.getElementById("modalCita").style.display = "flex";
    document.getElementById("id_paciente").value = idPaciente;

    let select = document.getElementById("doctor_select");

    if(tieneDoctor == 1)
    {
        select.disabled = true;
        select.innerHTML = `<option>Ya asignado: ${nombreDoctor}</option>`;
    }
    else
    {
        select.disabled = false;
        cargarDoctores();
    }
}

function cerrarModal()
{
    document.getElementById("modalCita").style.display = "none";
}