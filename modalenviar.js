document.getElementById('formContacto').addEventListener('submit', function(e) {
    e.preventDefault(); // evita el envío normal del formulario

    const form = e.target;
    const datos = new FormData(form);

    fetch('enviar.php', {
        method: 'POST',
        body: datos
    })
    .then(response => response.text())
    .then(result => {
        if (result.includes("Mensaje enviado")) {
            // Mostrar el modal si el mensaje fue enviado
            const modal = new bootstrap.Modal(document.getElementById('modalMensaje'));
            modal.show();

            // Al dar clic en "Aceptar", recargar la página
            document.getElementById('btnAceptar').addEventListener('click', () => {
                location.reload();
            });
        } else {
            alert("Error al enviar el mensaje:\n" + result);
        }
    })
    .catch(error => {
        alert("Ocurrió un error: " + error);
    });
});