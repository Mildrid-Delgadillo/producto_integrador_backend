<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Publicación</h1>
        <a href="/dashboard" class="btn btn-secondary">← Volver al Dashboard</a>
    </div>    <?php 
    // Verificar si el usuario es el dueño
    if(session()->get('user_id') && session()->get('user_id') == $post['user']): 
    ?>
        <h2>Actualizar publicación</h2>
        <form action="/publication/edit/<?= esc($post['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <input type="hidden" name="id" value="<?= esc($post['id']) ?>">
                <textarea class="form-control" name="content" rows="3"><?= esc($post['content']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Actualizar</button>
        </form>
    <?php else: ?>
        <div class="alert alert-danger" role="alert">
            [cite_start]No tienes permiso. [cite: 747]
        </div>
    <?php endif; ?>
</div>
