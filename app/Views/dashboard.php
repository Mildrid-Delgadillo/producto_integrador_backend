<div class="container mt-5">
    <h1 class="mb-2 text-center">👋 Bienvenido, <?= session()->get('user_name') ?>!</h1>
    <p class="text-center text-muted mb-5">Aquí tienes una vista rápida de tus imágenes recientes.</p>

    <div class="row row-cols-1 row-cols-md-2 g-4 mb-5 justify-content-center">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-primary">
                <div class="card-body text-center">
                    <i class="bi bi-cloud-upload" style="font-size: 2rem; color: #0d6efd;"></i>
                    <h5 class="card-title mt-2">Subir Nueva</h5>
                    <a href="/gallery" class="btn btn-outline-primary btn-sm mt-2">Ir al Gestor Completo</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-person-gear" style="font-size: 2rem; color: #6c757d;"></i>
                    <h5 class="card-title mt-2">Mi Perfil</h5>
                    <a href="#" class="btn btn-outline-secondary btn-sm mt-2 disabled">Editar Datos</a>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>🖼️ Tus Imágenes (Arrastra para reordenar)</h4>
        <span class="badge bg-info text-dark">Total: <?= count($images) ?></span>
    </div>

    <?php if(empty($images)): ?>
        <div class="alert alert-warning text-center">
            No tienes imágenes aún. <a href="/gallery">¡Sube la primera aquí!</a>
        </div>
    <?php else: ?>
        <div id="image-grid" class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3">
            <?php foreach($images as $img): ?>
                <div class="col image-item" data-id="<?= $img['id'] ?>">
                    <div class="card h-100 shadow-sm position-relative group-hover-effect" style="cursor: move;">
                        <img src="/uploads/<?= esc($img['file_name']) ?>" 
                             class="card-img-top rounded" 
                             alt="Preview" 
                             style="height: 150px; object-fit: cover;"
                             data-bs-toggle="modal" 
                             data-bs-target="#imageModal" 
                             data-bs-img="/uploads/<?= esc($img['file_name']) ?>">
                        
                        <div class="position-absolute top-0 end-0 p-1">
                            <span class="badge bg-light text-dark opacity-75"><i class="bi bi-arrows-move"></i></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body text-center position-relative">
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
        <img src="" id="modalImage" class="img-fluid rounded shadow-lg" alt="Imagen ampliada">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Lógica para el Modal (Ampliar Imagen)
    var imageModal = document.getElementById('imageModal');
    imageModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Imagen que disparó el modal
        var imgSrc = button.getAttribute('data-bs-img'); // Extraer la URL
        var modalImg = document.getElementById('modalImage');
        modalImg.src = imgSrc;
    });

    // 2. Lógica para Reordenar (SortableJS)
    var grid = document.getElementById('image-grid');
    if(grid){
        new Sortable(grid, {
            animation: 150,
            ghostClass: 'bg-light',
            onEnd: function (evt) {
                // Aquí podrías enviar el nuevo orden al servidor con AJAX
                console.log('Nuevo orden detectado. ID movido:', evt.item.getAttribute('data-id'));
                // Ejemplo: fetch('/gallery/reorder', { ... });
            }
        });
    }
});
</script>

<style>
.group-hover-effect:hover {
    transform: scale(1.03);
    transition: transform 0.2s;
    border-color: #0d6efd;
}
</style>
