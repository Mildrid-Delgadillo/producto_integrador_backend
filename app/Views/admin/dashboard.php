<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>🛡️ Panel de Administración</h1>
        <a href="/dashboard" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Ir a mi Dashboard Personal
        </a>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-danger">
        <div class="card-header bg-danger text-white d-flex align-items-center">
            <i class="bi bi-people-fill me-2"></i> 
            <h5 class="mb-0">Gestión de Usuarios</h5>
        </div>
        <div class="card-body">
            <p class="card-text text-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> 
                <strong>Advertencia:</strong> Borrar un usuario eliminará permanentemente TODAS las imágenes que haya subido a su galería. Esta acción no se puede deshacer.
            </p>
            
            <div class="table-responsive mt-4">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($users)): ?>
                            <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?= esc($user['id']) ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary text-white rounded-circle me-2 d-flex justify-content-center align-items-center" style="width: 35px; height: 35px;">
                                                <?= strtoupper(substr(esc($user['firstname']), 0, 1)) ?>
                                            </div>
                                            <?= esc($user['firstname'] . ' ' . $user['lastname']) ?>
                                        </div>
                                    </td>
                                    <td><?= esc($user['email']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>">
                                            <?= ucfirst(esc($user['role'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="/admin/delete/<?= $user['id'] ?>" 
                                           class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center"
                                           style="gap: 5px;"
                                           onclick="return confirm('⚠️ ADVERTENCIA DE SEGURIDAD ⚠️\n\nEstás a punto de eliminar al usuario: <?= esc($user['email']) ?>.\n\nEsta acción borrará su cuenta y TODAS las imágenes que haya subido a la galería de forma permanente.\n\n¿Estás absolutamente seguro de que deseas continuar?');">
                                            <i class="bi bi-trash-fill"></i> Eliminar Usuario y Datos
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
                                    <p class="mt-2">No hay otros usuarios registrados en el sistema.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
