document.addEventListener('DOMContentLoaded', () => {
    const busquedaForm = document.querySelector('.busqueda-form');
    const modal = document.getElementById('busquedaModal');
    const closeBtnBusqueda = modal.querySelector('.close-busqueda');
    const modalBtnBusqueda = modal.querySelector('.modal-btn-busqueda');

    // Funciones para mostrar y ocultar el modal
    const showModal = (message) => {
        document.getElementById('busqueda-message').textContent = message;
        modal.style.display = 'block';
    };

    const hideModal = () => {
        modal.style.display = 'none';
    };

    // Eventos para cerrar el modal
    closeBtnBusqueda.addEventListener('click', hideModal);
    modalBtnBusqueda.addEventListener('click', hideModal);
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            hideModal();
        }
    });

    // Validación del formulario de búsqueda
    busquedaForm.addEventListener('submit', (event) => {
        event.preventDefault();
        
        const ciudad = document.getElementById('ciudad').value.trim();
        const pais = document.getElementById('pais').value.trim();
        const precio = document.getElementById('precio').value.trim();
        const fecha = document.getElementById('fecha').value;

        // Validación de campos obligatorios
        if (!ciudad || !pais) {
            showModal('Por favor, completa los campos de ciudad y país.');
            return;
        }

        // Validación del precio
        if (precio && precio <= 0) {
            showModal('El precio debe ser mayor que 0.');
            return;
        }

        // Validación de la fecha
        if (fecha) {
            const fechaSeleccionada = new Date(fecha);
            const hoy = new Date();
            if (fechaSeleccionada < hoy) {
                showModal('La fecha no puede ser anterior a hoy.');
                return;
            }
        }

        // Si todo está correcto, enviar el formulario
        showModal('Búsqueda realizada con éxito. Redirigiendo...');
        setTimeout(() => {
            busquedaForm.submit();
        }, 2000);
    });
});