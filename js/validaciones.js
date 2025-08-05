function inicializarValidacionLogin() {
    const form = document.getElementById('loginForm');
    const usuario = document.getElementById('usuario');
    const password = document.getElementById('password');

    // Mensajes de feedback
    const usuarioInvalid = usuario.nextElementSibling;
    const usuarioValid = usuarioInvalid.nextElementSibling;

    const passwordFeedbackGroup = password.closest('.position-relative').parentElement.nextElementSibling;
    const passwordInvalid = passwordFeedbackGroup.querySelector('.invalid-feedback');
    const passwordValid = passwordFeedbackGroup.querySelector('.valid-feedback');

    if (!form || !usuario || !password) return;

    function mostrarFeedback(valid, invalid, esValido) {
        valid.classList.toggle('d-block', esValido);
        valid.classList.toggle('d-none', !esValido);
        invalid.classList.toggle('d-block', !esValido);
        invalid.classList.toggle('d-none', esValido);
    }

    function validarUsuario() {
        const valor = usuario.value.trim();
        const esValido = valor.length > 5;
        usuario.classList.toggle('is-valid', esValido);
        usuario.classList.toggle('is-invalid', !esValido);
        mostrarFeedback(usuarioValid, usuarioInvalid, esValido);
        return esValido;
    }

    function validarPassword() {
        const valor = password.value.trim();
        const esValido = valor.length >= 6;
        password.classList.toggle('is-valid', esValido);
        password.classList.toggle('is-invalid', !esValido);
        mostrarFeedback(passwordValid, passwordInvalid, esValido);
        return esValido;
    }

    usuario.addEventListener('input', validarUsuario);
    password.addEventListener('input', validarPassword);

    form.addEventListener('submit', function (e) {
        const usuarioOk = validarUsuario();
        const passOk = validarPassword();
        if (!usuarioOk || !passOk) {
            e.preventDefault();
        }
    });
}


//Validacion habitaciones
function inicializarValidacionHabitaciones() {
    const form = document.getElementById('habitacionesForm');
    const nombre = document.getElementById('nombre_habitacion');
    const capacidad = document.getElementById('capacidad');
    const imagen = document.getElementById('imagen');

    if (!form || !nombre || !capacidad || !imagen) return;

    function validarNombre() {
        const valor = nombre.value;
        const esValido = valor !== 'seleeciona'; 
        nombre.classList.toggle('is-valid', esValido);
        nombre.classList.toggle('is-invalid', !esValido);
        return esValido;
    }

    function validarCapacidad() {
        const valor = parseInt(capacidad.value, 10);
        const esValido = !isNaN(valor) && valor >= 1 && valor <= 10;
        capacidad.classList.toggle('is-valid', esValido);
        capacidad.classList.toggle('is-invalid', !esValido);
        return esValido;
    }

    function validarImagen() {
        const archivo = imagen.files[0];
        if (!archivo) {
            imagen.classList.add('is-invalid');
            imagen.classList.remove('is-valid');
            return false;
        }

        const extensionesValidas = ['jpg', 'jpeg', 'png', 'gif', 'jfif', 'webp'];
        const extension = archivo.name.split('.').pop().toLowerCase();
        const esValido = extensionesValidas.includes(extension);

        imagen.classList.toggle('is-valid', esValido);
        imagen.classList.toggle('is-invalid', !esValido);
        return esValido;
    }
    
    nombre.addEventListener('change', validarNombre);
    capacidad.addEventListener('input', validarCapacidad);
    imagen.addEventListener('change', validarImagen);
     
    form.addEventListener('submit', function (e) {
        const nombreOk = validarNombre();
        const capacidadOk = validarCapacidad();
        const imagenOk = validarImagen();
        if (!nombreOk || !capacidadOk || !imagenOk) {
            e.preventDefault();
        }
    });
}

function inicializarValidacionHuespedes() {
    const ciudadSelect = document.getElementById('ciudad');
    const ciudadOtroInput = document.getElementById('ciudad_otro');
    const form = document.getElementById('formReserva');

    if (!form || !ciudadSelect || !ciudadOtroInput) return; // Added null check

    // Initial state for 'ciudad_otro'
    if (ciudadSelect.value === 'Otra') {
        ciudadOtroInput.disabled = false;
        ciudadOtroInput.setAttribute('required', 'true');
    } else {
        ciudadOtroInput.disabled = true;
        ciudadOtroInput.removeAttribute('required');
        ciudadOtroInput.value = '';
    }

    ciudadSelect.addEventListener('change', function() {
        if (this.value === 'Otra') {
            ciudadOtroInput.disabled = false;
            ciudadOtroInput.setAttribute('required', 'true');
            // Add is-invalid immediately if value is empty and required
            if (ciudadOtroInput.value.trim() === '') {
                ciudadOtroInput.classList.add('is-invalid');
                ciudadOtroInput.classList.remove('is-valid');
            }
        } else {
            ciudadOtroInput.disabled = true;
            ciudadOtroInput.removeAttribute('required');
            ciudadOtroInput.value = '';
            ciudadOtroInput.classList.remove('is-invalid', 'is-valid'); // Clear validation state
        }
    });

    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault(); // Prevent default form submission
            event.stopPropagation(); // Stop the event from bubbling up
        }
        form.classList.add('was-validated'); // Add Bootstrap's validation classes
    }, false);

    // Real-time validation for all form elements
    const formControls = form.querySelectorAll('.form-control, .form-select');
    formControls.forEach(control => {
        control.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
        control.addEventListener('change', function() { // Added change event for select/checkbox/radio
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        });
    });

    // Specific handling for 'ciudad_otro' validation when 'Otra' is selected
    ciudadOtroInput.addEventListener('input', function() {
        if (ciudadSelect.value === 'Otra') {
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        }
    });
}

let validacionEstadiaInicializada = false;

function inicializarValidacionEstadias() {
    if (validacionEstadiaInicializada) return;
    validacionEstadiaInicializada = true;

    const form = document.getElementById('formEstadia');
    const fechaEntrada = document.getElementById('fecha_inicio');
    const fechaSalida = document.getElementById('fecha_fin');

    if (!form || !fechaEntrada || !fechaSalida) return;

    function validarFechas() {
        const entrada = new Date(fechaEntrada.value);
        const salida = new Date(fechaSalida.value);
        const esValido = entrada < salida;
        
        if (esValido) {
            fechaEntrada.classList.remove('is-invalid');
            fechaSalida.classList.remove('is-invalid');
            // No agregamos is-valid para evitar borde verde y check
        } else {
            fechaEntrada.classList.add('is-invalid');
            fechaSalida.classList.add('is-invalid');
            // No agregamos is-valid
        }
    
        return esValido;
    }


    // Validación en tiempo real de fechas
    fechaEntrada.addEventListener('input', validarFechas);
    fechaSalida.addEventListener('input', validarFechas);

    // Validar cada campo individualmente (Bootstrap validation)
    const formControls = form.querySelectorAll('.form-control, .form-select');
    formControls.forEach(control => {
        function validarCampo() {
            if (control.checkValidity()) {
                control.classList.remove('is-invalid');
                control.classList.add('is-valid');
            } else {
                control.classList.remove('is-valid');
                control.classList.add('is-invalid');
            }
        }
        control.addEventListener('input', validarCampo);
        control.addEventListener('change', validarCampo);
    });

    // Validar al enviar el formulario
    form.addEventListener('submit', function(event) {
        const fechasValidas = validarFechas();
        // checkValidity() verifica todos los campos requeridos y patrones HTML5
        if (!form.checkValidity() || !fechasValidas) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
}

