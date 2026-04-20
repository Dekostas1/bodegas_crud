// Validación de eliminación
function confirmarEliminacion(bodegaNombre) {
    return confirm(`¿Estás seguro de que deseas eliminar la bodega "${bodegaNombre}"?\n\nEsta acción NO se puede deshacer.`);
}

// Validación de formulario al crear bodega
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const codigo = form.querySelector('input[name="codigo"]');
            
            if (codigo && codigo.value.length > 5) {
                e.preventDefault();
                alert('El código no puede exceder 5 caracteres');
                return false;
            }
        });
    });
});