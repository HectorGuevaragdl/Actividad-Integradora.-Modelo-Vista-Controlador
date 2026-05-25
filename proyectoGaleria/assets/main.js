// Solo para mejorar la experiencia, las confirmaciones ya están con onclick
document.addEventListener('DOMContentLoaded', function() {
    // Auto-ocultar mensajes después de 4 segundos
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});