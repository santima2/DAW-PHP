document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('mensajeForm');
    const btn = document.getElementById('btnEnviar');
    const modal = document.getElementById('validationModal');
    const modalMessage = document.getElementById('modal-message');
    const closeBtn = modal ? modal.querySelector('.close') : null;
    const modalBtn = modal ? modal.querySelector('.modal-btn') : null;

    function showModal(msg) {
        if (!modal) return alert(msg);
        modalMessage.textContent = msg;
        modal.style.display = 'block';
    }

    function hideModal() {
        if (!modal) return;
        modal.style.display = 'none';
    }

    if (closeBtn) closeBtn.addEventListener('click', hideModal);
    if (modalBtn) modalBtn.addEventListener('click', hideModal);
    window.addEventListener('click', (e) => {
        if (e.target === modal) hideModal();
    });

    // Validación desde el evento submit del formulario.
    // De este modo no dependemos del atributo `type` del botón: si el usuario pulsa
    // Enter o usa cualquier control que dispare el submit, la validación ocurre igual.
    form.addEventListener('submit', (e) => {
        e.preventDefault(); // siempre interceptamos y validamos en JS
        const tipo = document.getElementById('tipoMensaje').value.trim();
        const texto = document.getElementById('textoMensaje').value.trim();

        if (!tipo) {
            showModal('Selecciona un tipo de mensaje.');
            return;
        }
        if (!texto) {
            showModal('Escribe el mensaje antes de enviar.');
            return;
        }
        if (texto.length > 500) {
            showModal('El mensaje no puede superar 500 caracteres.');
            return;
        }

        // Si todo es válido, redirigimos (aquí se podría usar fetch para enviar al servidor)
        window.location.href = 'respuestaMensaje.html';
    });
});
