// Este script espera a que el documento esté listo
document.addEventListener('DOMContentLoaded', function() {
    
    // Busca todos los botones que tengan la clase 'btn-delete'
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    // Añade un "escuchador" de clics a cada botón
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            
            // Muestra un diálogo de confirmación
            const confirmed = confirm('¿Estás realmente seguro de que quieres eliminar este usuario?');
            
            // Si el usuario hace clic en "Cancelar" (confirmed es falso)
            if (!confirmed) {
                // Previene que el enlace se siga (cancela el borrado)
                event.preventDefault(); 
            }
        });
    });
});
