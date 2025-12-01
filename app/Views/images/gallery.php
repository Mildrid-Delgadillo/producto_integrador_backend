<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📸 Mi Galería</h1>
        
        <div>
            <div class="btn-group me-2">
                <a href="/gallery/exportExcel" class="btn btn-success btn-sm">📊 Excel</a>
                <a href="/gallery/exportPdf" class="btn btn-danger btn-sm">📄 PDF</a>
            </div>
            
            <a href="/dashboard" class="btn btn-secondary btn-sm">← Volver</a>
        </div>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?php 
            if(is_array(session()->getFlashdata('error'))){
                foreach(session()->getFlashdata('error') as $err) echo $err;
            } else {
                echo session()->getFlashdata('error');
            }
            ?>
        </div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="/gallery/upload" method="post" enctype="multipart/form-data" class="row g-3 align-items-center">
                <?= csrf_field() ?>
                <div class="col-auto">
                    <label for="image" class="col-form-label fw-bold">Subir nueva imagen:</label>
                </div>
                <div class="col-auto">
                    <input type="file" name="image" class="form-control" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">Subir</button>
                </div>
                <div class="col-auto">
                    <span class="form-text">JPG, PNG, GIF (Max 2MB)</span>
                </div>
            </form>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if(!empty($images)): ?>
            <?php foreach($images as $img): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm hover-effect">
                        <img src="/uploads/<?= esc($img['file_name']) ?>" 
                             class="card-img-top" 
                             alt="Imagen usuario" 
                             style="height: 200px; object-fit: cover; cursor: pointer;"
                             data-bs-toggle="modal" 
                             data-bs-target="#galleryModal" 
                             data-bs-img="/uploads/<?= esc($img['file_name']) ?>">
                             
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?= esc($img['created_at']) ?></small>
                            <a href="/gallery/delete/<?= $img['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Borrar esta imagen permanentemente?');">
                                🗑 Borrar
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">No tienes imágenes aún. ¡Sube la primera!</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <div class="modal-body text-center position-relative">
        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
        <img src="" id="modalImage" class="img-fluid rounded shadow-lg" alt="Imagen ampliada">
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var galleryModal = document.getElementById('galleryModal');
    galleryModal.addEventListener('show.bs.modal', function (event) {
        // Botón (imagen) que disparó el modal
        var button = event.relatedTarget; 
        // Extraer la url de la imagen desde el atributo data-bs-img
        var imgSrc = button.getAttribute('data-bs-img'); 
        // Actualizar el src de la imagen del modal
        var modalImg = document.getElementById('modalImage');
        modalImg.src = imgSrc;
    });
});
</script>

<style>
.hover-effect:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    transition: all 0.3s ease;
}
</style>