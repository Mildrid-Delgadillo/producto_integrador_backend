<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="/js/app.js" defer></script>
    
</head>
<body>
        <a href="/user/create" class="btn btn-primary mb-3">Crear Nuevo Usuario</a>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
            <div class="mb-3">
    <a href="/user/create" class="btn btn-primary">Crear Nuevo Usuario</a>
    
    <div class="btn-group ms-2" role="group">
        <a href="/user/exportExcel" class="btn btn-success">📊 Exportar Excel</a>
        <a href="/user/exportPdf" class="btn btn-danger">📄 Exportar PDF</a>
    </div>
        <?php endif; ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= esc($user['id']) ?></td>
                            <td><?= esc($user['firstname']) ?> <?= esc($user['lastname']) ?></td>
                            <td><?= esc($user['email']) ?></td>
                            <td>
                                <a href="/user/edit/<?= esc($user['id']) ?>" class="btn btn-sm btn-info">Editar</a>
                                
                                <a href="/user/delete/<?= esc($user['id']) ?>" class="btn btn-sm btn-danger btn-delete">Borrar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No hay usuarios registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
