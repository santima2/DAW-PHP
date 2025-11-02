document.addEventListener('DOMContentLoaded', () => {
    const registroForm = document.querySelector('.registro-form');
    const modal = document.getElementById('registroModal');
    const closeBtnRegistro = modal.querySelector('.close-registro');
    const modalBtnRegistro = modal.querySelector('.modal-btn-registro');

    const showModal = (message) => {
        document.getElementById('registro-message').textContent = message;
        modal.style.display = 'block';
    };

    const hideModal = () => {
        modal.style.display = 'none';
    };

    closeBtnRegistro.addEventListener('click', hideModal);
    modalBtnRegistro.addEventListener('click', hideModal);
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            hideModal();
        }
    });

    // Validación del formulario de registro
    registroForm.addEventListener('submit', (event) => {
        event.preventDefault();
        
        const username = document.getElementById('nomUsuario').value.trim();
        const email = document.getElementById('correoelectronico').value.trim();
        const password = document.getElementById('contraseña').value;
        const confirmPassword = document.getElementById('contraseña2').value;
        const fechaNac = document.getElementById('fechanac').value;
        const ciudad = document.getElementById('ciudad').value.trim();
        const pais = document.getElementById('pais').value.trim();
        const foto = document.getElementById('fotoperfilusuario').files[0];

        // Validación de campos vacíos
        if (!username || !email || !password || !confirmPassword || !fechaNac || !ciudad || !pais) {
            showModal('Por favor, completa todos los campos obligatorios.');
            return;
        }

        //usuario
        if (!(/^[A-Za-z][A-Za-z0-9_]*$/.test(username))) {
            showModal('El nombre debe comenzar con una letra y solo puede contener letras, números y guiones bajos.');
            return;
        } else if (username.length < 3) {
            showModal('El nombre de usuario debe tener al menos 3 caracteres.');
            return;
        }
        else if (username.length > 15) {
            showModal('El nombre de usuario no debe pasar los 15 caracteres.');
            return;
        }
        
        //contraseñas
        if(!(/^[A-Za-z0-9_]*$/.test(password))) {
            showModal('La contraseña debe tener alfabeto ingles');
            return;
        }
        if(!(/[A-Z]/.test(password))) {
            showModal('La contraseña debe contener al menos una letra mayúscula');
            return;
        }
        if(!(/[A-Z]/.test(password))) {
            showModal('La contraseña debe contener al menos una letra minuscula');
            return;
        }
        if (password.length < 6) {
            showModal('La contraseña debe tener al menos 6 caracteres.');
            return;
        }
        if (password.length > 15) {
            showModal('La contraseña no debe pasar los 15 caracteres.');
            return;
        }

        if (password !== confirmPassword) {
            showModal('Las contraseñas no coinciden.');
            return;
        }

        //email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showModal('Por favor, introduce un email válido.');
            return;
        }
        const [parteLocal, dominio] = email.split('@');
        const parteLocalValida =/^[A-Za-z0-9!#$%&'*+\-/=?^_`{|}~.]+$/.test(parteLocal) && !parteLocal.startsWith('.') && !parteLocal.endsWith('.') && !parteLocal.includes('..');
        const subdominios = dominio.split('.');
        const dominioValido = subdominios.every(sub =>/^[A-Za-z0-9-]+$/.test(sub) && !sub.startsWith('-') && !sub.endsWith('-') && sub.length >= 1 && sub.length <= 63 );

            //longitudes mínimas y máximas
        if (parteLocal.length < 1 || parteLocal.length > 64 || dominio.length < 1 || dominio.length > 255){
            showModal('La parte local o el dominio tienen una longitud inválida.');
            return;
        }
        if (!parteLocalValida) {
            showModal('La parte local del email contiene caracteres no válidos o puntos mal colocados.');
            return;
        }
        if (!dominioValido) {
            showModal('El dominio del email es inválido.');
            return;
        }
        if (email.length > 254) {
            showModal('El email supera la longitud máxima de 254 caracteres.');
            return;
        }

        const sexo = document.getElementById('selectorgenero').value;
        if (!sexo) {
            showModal('Por favor, selecciona un sexo.');
            return;
        }

        // Validación de fecha de nacimiento
        const fechaNacDate = new Date(fechaNac);
        const hoy = new Date();
        const edad = hoy.getFullYear() - fechaNacDate.getFullYear();
        if (edad < 18) {
            showModal('Debes ser mayor de 18 años para registrarte.');
            return;
        }

        

        // Si todo está correcto, mostrar mensaje de éxito y enviar el formulario
        showModal('¡Registro exitoso! Inicie sesión:');
        setTimeout(() => {
            registroForm.submit();
        }, 2000);
    });

    // Previsualización de la imagen de perfil
    document.getElementById('fotoperfilusuario').addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {

            };
            reader.readAsDataURL(file);
        }
    });
});