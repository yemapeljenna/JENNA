// Animar el contenedor al cargar la página
gsap.from(".login, .registro", {
    duration: 0.8,
    opacity: 0,
    y: -30,
    ease: "power2.out"
});

// Animar el título
gsap.from("h3", {
    duration: 1,
    opacity: 0,
    scale: 0.8,
    ease: "back.out(1.7)",
    delay: 0.2
});

// Animar los inputs uno por uno
gsap.from("input", {
    duration: 0.6,
    opacity: 0,
    x: -20,
    stagger: 0.1,
    ease: "power2.out",
    delay: 0.4
});

// Animar el botón
gsap.from("button", {
    duration: 0.6,
    opacity: 0,
    scale: 0.9,
    ease: "power2.out",
    delay: 0.8
});

// Animación de hover en botones
const buttons = document.querySelectorAll("button");

buttons.forEach(button => {
    button.addEventListener("mouseenter", () => {
        gsap.to(button, { 
            scale: 1.05, 
            duration: 0.3, 
            ease: "power1.out" 
        });
    });

    button.addEventListener("mouseleave", () => {
        gsap.to(button, { 
            scale: 1, 
            duration: 0.3, 
            ease: "power1.out" 
        });
    });
});

// Efecto de foco en inputs
const inputs = document.querySelectorAll("input[type='text'], input[type='password'], input[type='email']");

inputs.forEach(input => {
    input.addEventListener("focus", () => {
        gsap.to(input, { 
            scale: 1.02, 
            duration: 0.2, 
            ease: "power1.out" 
        });
    });

    input.addEventListener("blur", () => {
        gsap.to(input, { 
            scale: 1, 
            duration: 0.2, 
            ease: "power1.out" 
        });
    });
});

// Mostrar mensajes de error o éxito si existen en la URL
window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const error = urlParams.get('error');
    const success = urlParams.get('success');
    
    const form = document.querySelector('form');
    
    if (error) {
        const mensajesError = {
            'campos_vacios': 'Por favor completa todos los campos.',
            'correo_invalido': 'El formato del correo no es válido.',
            'usuario_existe': 'El nombre de usuario ya está en uso.',
            'correo_existe': 'El correo electrónico ya está registrado.',
            'error_servidor': 'Error en el servidor. Inténtalo más tarde.',
            'contrasena_incorrecta': 'Contraseña incorrecta.',
            'usuario_no_existe': 'El usuario no existe.'
        };
        
        const mensajeDiv = document.createElement('div');
        mensajeDiv.className = 'error';
        mensajeDiv.textContent = mensajesError[error] || 'Ha ocurrido un error.';
        form.insertBefore(mensajeDiv, form.firstChild);
        
        gsap.from(mensajeDiv, {
            duration: 0.5,
            opacity: 0,
            y: -10,
            ease: "power2.out"
        });
    }
    
    if (success) {
        const mensajesExito = {
            'registro_exitoso': '¡Registro exitoso! Ya puedes iniciar sesión.',
            'sesion_cerrada': 'Has cerrado sesión correctamente.'
        };
        
        const mensajeDiv = document.createElement('div');
        mensajeDiv.className = 'success';
        mensajeDiv.textContent = mensajesExito[success] || '¡Operación exitosa!';
        form.insertBefore(mensajeDiv, form.firstChild);
        
        gsap.from(mensajeDiv, {
            duration: 0.5,
            opacity: 0,
            y: -10,
            ease: "power2.out"
        });
    }
});