const formulario = document.getElementById("formulario");

if (formulario){
    //Declaración de constantes y función para eventos
    formulario.addEventListener("submit", function(lirusa){
        const Nombre = document.getElementById("nombre").value.trim();
        const Apellido = document.getElementById("apellido").value.trim();
        const Email = document.getElementById("email").value.trim();
        const Clave = document.getElementById("password").value.trim();
        const Monto = document.getElementById("monto").value.trim();

        /* VALIDACIÓN
        OPERADORES LÓGICOS:
        AND (&&) - Y - CONJUNCIÓN
        OR (||) - O - DISYUNCIÓN
        NOT (!) - NO - NEGACIÓN
        */

        // aquí usamos OR porque con que UN campo esté vacío ya está mal
        if (Nombre === "" || Apellido === "" || Email === "" || Clave === "" || Monto === "") {
            lirusa.preventDefault(); // evita que se envíe el formulario
            alert("Rellenar todos los campos");
            return false;
        } else {
            alert("Datos enviados correctamente");
            return true;
        }
    });
}