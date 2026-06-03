document.addEventListener("DOMContentLoaded", cargarPacientes);

function cargarPacientes()
{
    fetch("/proyecto_para_web/Api/endpoints/dashboard_doctor.php")
    .then(res => res.json())
    .then(data => {

        let tabla = document.getElementById("tablaPacientes");

        tabla.innerHTML = "";

        data.forEach(p => {

            tabla.innerHTML += `
                <tr>

                    <td>${p.nombre_completo}</td>

                    <td>
                        ${p.fecha ?? "Sin cita"}
                    </td>

                    <td>
                        ${p.hora ?? ""}
                    </td>

                    <td>
                        ${p.telefono1 ?? "Sin contacto"}
                    </td>

                </tr>
            `;
        });

    });
}