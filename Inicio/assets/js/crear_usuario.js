/* =========================
   VALIDAR Y CREAR USUARIO
========================= */

const formUsuario = document.getElementById("formulario_usuario");

if(formUsuario)
{
    formUsuario.addEventListener("submit", function(e)
    {
        e.preventDefault();

        let correo = document.getElementById("correo").value;

        fetch("/proyecto_para_web/Api/endpoints/verificar_correo.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "correo=" + encodeURIComponent(correo)
        })
        .then(res => res.json())
        .then(data => {

            if(data.existe)
            {
                alert(" Este correo ya está registrado");
                return;
            }
            
            else{
                 alert("  registrado con exito");
                
                enviarUsuario();
                return;
            }
            

        });

    });
}


/* =========================
   ENVIAR USUARIO AL BACKEND
========================= */

function enviarUsuario()
{
    const datos = new URLSearchParams();

    datos.append("nombre", document.getElementById("nombre").value);
    datos.append("correo", document.getElementById("correo").value);
    datos.append("contrasena", document.getElementById("contrasena").value);
    datos.append("telefono1", document.getElementById("telefono1").value);
    datos.append("telefono2", document.getElementById("telefono2").value);
    datos.append("fecha", document.getElementById("fecha").value);
    datos.append("sexo", document.getElementById("sexo").value);
    datos.append("tipo_usuario", document.getElementById("tipo_usuario").value);
    datos.append("consultorio", document.getElementById("consultorio").value);

    fetch("/proyecto_para_web/Api/endpoints/crear_usuario_endpoint.php", {
    method: "POST",
    body: datos
})
.then(res => res.text())   // 👈 IMPORTANTE
.then(data => {

    console.log("RESPUESTA DEL SERVER:");
    console.log(data); // aquí verás el error real

});
}