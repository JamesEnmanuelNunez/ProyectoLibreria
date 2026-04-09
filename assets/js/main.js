// Archivo principal de Javascript para agregar dinamismo e interacciones
document.addEventListener("DOMContentLoaded", () => {
    
    // 1. Animación suave en las tarjetas al cruzar el scroll (Opcional pero recomendado para UI)
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.5s ease ' + (index * 0.1) + 's';
        
        // Timeout para que entren después de cargar la página
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    });

    // 2. Validación en cliente del Formulario de contacto
    const contactForm = document.querySelector('form[action="procesar/peticion_contacto.php"]');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const correo = document.getElementById('correo').value.trim();
            const comentario = document.getElementById('comentario').value.trim();

            if (nombre === '' || correo === '' || comentario === '') {
                e.preventDefault(); // Detener el envío
                alert("Por favor, rellena los campos obligatorios antes de enviar (Validado por Javascript).");
            }
        });
    }

});
