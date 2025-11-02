document.addEventListener('DOMContentLoaded', () => {
    const formLogin = document.getElementById('formLogin');
    const modal = document.getElementById('validationModal');
    const closeBtn = modal.querySelector('.close');
    const modalBtn = modal.querySelector('.modal-btn');
    
    // Funciones para mostrar y ocultar el modal
    const showModal = (message) => {
        document.getElementById('modal-message').textContent = message;
        modal.style.display = 'block';
    };

    const hideModal = () => {
        modal.style.display = 'none';
    };

    // Eventos para cerrar el modal
    closeBtn.addEventListener('click', hideModal);
    modalBtn.addEventListener('click', hideModal);
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            hideModal();
        }
    });

    // Validación del formulario
    formLogin.addEventListener('submit', (event) => {
        const usuario = document.getElementById('usuario').value;
        const password = document.getElementById('password').value;
        
        const usuarioLimpio = usuario.trim();
        const passwordLimpio = password.trim();
        
        if (usuarioLimpio === '' || passwordLimpio === '') {
            event.preventDefault();
            showModal('Completa ambos campos antes de enviar el formulario.');
            return false;
        }
        return true;
    });
});