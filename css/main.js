// Pregunta antes de eliminar o cambiar algo importante.
// Si el usuario presiona "Cancelar", el enlace no se ejecuta.
function confirmarAccion(mensaje) {
    return confirm(mensaje);
}

// Oculta los mensajes de éxito después de 5 segundos
setTimeout(function () {
    var avisos = document.querySelectorAll('.aviso.ok');
    avisos.forEach(function (aviso) {
        aviso.style.display = 'none';
    });
}, 5000);
