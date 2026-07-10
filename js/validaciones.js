const formulario = document.getElementById("formRegistro");
const mensaje = document.getElementById("mensaje");

formulario.addEventListener("submit", function (e) {
    e.preventDefault();

    const nombre = document.getElementById("nombre").value.trim();
    const correo = document.getElementById("correo").value.trim();
    const telefono = document.getElementById("telefono").value.trim();
    const direccion = document.getElementById("direccion").value.trim();
    const edad = document.getElementById("edad").value.trim();

    if (nombre === "") {
        mostrarMensaje("El nombre es obligatorio", "error");
        return;
    }

    if (nombre.length < 3) {
        mostrarMensaje("El nombre debe tener al menos 3 caracteres", "error");
        return;
    }

    if (!correo.includes("@")) {
        mostrarMensaje("Correo inválido", "error");
        return;
    }

    if (telefono.length < 8) {
        mostrarMensaje("Teléfono inválido", "error");
        return;
    }

    const usuario = {
        nombre,
        correo,
        telefono,
        direccion,
        edad
    };

    localStorage.setItem("usuario", JSON.stringify(usuario));

    fetch("backend/guardar.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:
            `nombre=${encodeURIComponent(nombre)}&correo=${encodeURIComponent(correo)}&telefono=${encodeURIComponent(telefono)}&direccion=${encodeURIComponent(direccion)}&edad=${encodeURIComponent(edad)}`
    })
    .then(response => response.text())
    .then(data => {
        mostrarMensaje(data, "success");
    })
    .catch(error => {
        mostrarMensaje("Error conectando con el servidor", "error");
    });
});

function mostrarMensaje(texto, tipo) {
    mensaje.innerHTML = texto;
    mensaje.className = "";
    mensaje.classList.add(tipo);
}

document.getElementById("correo").addEventListener("input", () => {
    const correo = document.getElementById("correo").value;

    if (correo.includes("@")) {
        mostrarMensaje("Correo válido", "success");
    }
});

document.getElementById("limpiar").addEventListener("click", () => {
    localStorage.clear();
    formulario.reset();
    mostrarMensaje("Datos eliminados correctamente", "success");
});