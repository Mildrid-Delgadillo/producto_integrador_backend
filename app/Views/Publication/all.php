<?php 
setlocale(LC_TIME, "esp");
?>

    <?php 
    // Mostrar errores de VALIDACIÓN (ej. "el campo content es requerido")
    if (isset(session()->validation)): 
    ?>
        <div class="alert alert-danger mt-3" role="alert">
            <?= session()->validation->listErrors() ?>
        </div>
    <?php endif; ?>
    <?php 
    // 1. Mostrar formulario de "Publicar"
    if(session()->get('user_id')): 
    ?>
        <form action="/publication/add" method="post" class="mt-3">
            <?= csrf_field() ?>
            <div class="form-group">
                <textarea class="form-control" name="content" rows="3" placeholder="Escribe algo"></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Publicar</button>
        </form>
    <?php endif; ?>


    <?php 
    foreach ($posts as $item): 
    ?>
        <div class="card bg-light mb-3">
            <div class="card-body">
                <strong><?= esc($item['name']) ?></strong> 
                <small><?= strftime("%A, %d de %B de %Y %I:%M", strtotime($item['posted_time'])); ?></small>
                
                <p class="card-text"><?= esc($item['content']); ?></p>

                <?php 
                if(session()->get('user_id') && session()->get('user_id') == $item['user']): 
                ?>
                    <a class="btn btn-primary btn-sm" href="/publication/edit/<?= $item['id'] ?>" role="button">Editar</a>
                    <a class="btn btn-danger btn-sm" href="/publication/delete/<?= $item['id'] ?>" role="button" onclick="return confirm('¿Estás seguro?')">Borrar</a>
                <?php endif; ?>

            </div>
        </div>
    <?php endforeach; ?>

</div>