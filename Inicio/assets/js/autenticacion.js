document.addEventListener("DOMContentLoaded", () =>
{
    const form = document.getElementById("formulario_login");

    if(!form) return;

    form.addEventListener("submit", function(e)
    {
        e.preventDefault();

        console.count("LOGIN EJECUTADO");

        let correo = document.getElementById("correo").value;
        let pwd = document.getElementById("pwd").value;

        fetch("/proyecto_para_web/Api/endpoints/login_endpoint.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `correo=${encodeURIComponent(correo)}&pwd=${encodeURIComponent(pwd)}`
        })
        .then(res => res.json())
        .then(data =>
        {
            console.log("RESPUESTA LOGIN:", data);

            if(data.status !== "ok")
            {
                alert("Correo o contraseña incorrectos");
                return;
            }

            alert("Bienvenido " + data.nombre);

            let tipo = String(data.tipo || "")
                .trim()
                .toLowerCase();

            console.log("TIPO NORMALIZADO:", tipo);

            switch(tipo)
            {
                case "doctor":
                    window.location.replace("/proyecto_para_web/Inicio/Modulos/dashboard/Dashboard_Doctor.php");
                    break;

                case "enfermera":
                    window.location.replace("/proyecto_para_web/Inicio/Modulos/dashboard/Dashboard_enfermera.php");
                    break;

                case "paciente":
                   window.location.replace("/proyecto_para_web/Inicio/Modulos/dashboard/Dashboard_Paciente.php");
                    break;

                default:
                    console.log("Tipo no reconocido:", data.tipo);
                    alert("Tipo de usuario inválido");
            }
        })
        .catch(error =>
        {
            console.error("ERROR LOGIN:", error);
            alert("Error de conexión con el servidor");
        });
    });
});