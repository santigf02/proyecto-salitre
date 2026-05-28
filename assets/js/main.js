// ========================================
// SALITRE — JavaScript principal
// ========================================

// Menú hamburguesa
const menuToggle = document.getElementById('menuToggle');
const navPrincipal = document.getElementById('navPrincipal');

if (menuToggle && navPrincipal) {
    menuToggle.addEventListener('click', function () {
        navPrincipal.classList.toggle('abierto');
    });
}

// Filtro de categorías en la carta
const filtros = document.querySelectorAll('.filtro-btn');
const secciones = document.querySelectorAll('.categoria-seccion');

filtros.forEach(function (btn) {
    btn.addEventListener('click', function () {
        // Marcar botón activo
        filtros.forEach(function (b) { b.classList.remove('activo'); });
        btn.classList.add('activo');

        const categoria = btn.dataset.categoria;

        secciones.forEach(function (seccion) {
            if (categoria === 'todas' || seccion.dataset.categoria === categoria) {
                seccion.style.display = 'block';
            } else {
                seccion.style.display = 'none';
            }
        });
    });
});

// Validación del formulario de reservas
const formReserva = document.getElementById('formReserva');

if (formReserva) {
    formReserva.addEventListener('submit', function (e) {
        let valido = true;

        // Limpiar errores previos
        document.querySelectorAll('.error-campo').forEach(function (el) {
            el.classList.remove('visible');
        });

        // Validar nombre
        const nombre = document.getElementById('nombre');
        if (!nombre.value.trim()) {
            mostrarError('error-nombre', 'El nombre es obligatorio.');
            valido = false;
        }

        // Validar apellidos
        const apellidos = document.getElementById('apellidos');
        if (!apellidos.value.trim()) {
            mostrarError('error-apellidos', 'Los apellidos son obligatorios.');
            valido = false;
        }

        // Validar email
        const email = document.getElementById('email');
        const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email.value.trim() || !regexEmail.test(email.value)) {
            mostrarError('error-email', 'Introduce un correo electrónico válido.');
            valido = false;
        }

        // Validar teléfono
        const telefono = document.getElementById('telefono');
        const regexTel = /^[679]\d{8}$/;
        if (!regexTel.test(telefono.value.trim())) {
            mostrarError('error-telefono', 'Introduce un teléfono válido (9 dígitos, empieza por 6, 7 o 9).');
            valido = false;
        }

        // Validar fecha (no puede ser pasada)
        const fecha = document.getElementById('fecha');
        const hoy = new Date();
        hoy.setHours(0, 0, 0, 0);
        const fechaReserva = new Date(fecha.value);
        if (!fecha.value || fechaReserva < hoy) {
            mostrarError('error-fecha', 'La fecha debe ser hoy o posterior.');
            valido = false;
        }

        // Validar hora
        const hora = document.getElementById('hora');
        if (!hora.value) {
            mostrarError('error-hora', 'Selecciona una hora de reserva.');
            valido = false;
        }

        // Validar comensales
        const comensales = document.getElementById('comensales');
        if (!comensales.value || comensales.value < 1 || comensales.value > 12) {
            mostrarError('error-comensales', 'El número de comensales debe estar entre 1 y 12.');
            valido = false;
        }

        if (!valido) {
            e.preventDefault();
        }
    });
}

function mostrarError(id, mensaje) {
    const el = document.getElementById(id);
    if (el) {
        el.textContent = mensaje;
        el.classList.add('visible');
    }
}

// Fijar fecha mínima en el input de fecha (hoy)
const inputFecha = document.getElementById('fecha');
if (inputFecha) {
    const hoy = new Date();
    const yyyy = hoy.getFullYear();
    const mm = String(hoy.getMonth() + 1).padStart(2, '0');
    const dd = String(hoy.getDate()).padStart(2, '0');
    inputFecha.min = yyyy + '-' + mm + '-' + dd;
}
