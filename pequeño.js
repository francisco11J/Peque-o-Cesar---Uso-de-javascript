const formulario = document.getElementById("formulario");

if (formulario){
    //Declaración de constantes y función para eventos
    formulario.addEventListener("submit", function(Lirusisa){
        const Nombre = document.getElementById("nombre").value.trim();
        const Apellido = document.getElementById("apellido").value.trim();
        const Email = document.getElementById("email").value.trim();
        const Password = document.getElementById("password").value.trim();

        if(Nombre === "" || Apellido === "" || Email === "" || Password === "") {
            Lirusisa.preventDefault();
            alert("Rellenar los campos")
            return false;
        } else {
            alert("Datos enviados correctamente");
            return true;
        }
    });
}