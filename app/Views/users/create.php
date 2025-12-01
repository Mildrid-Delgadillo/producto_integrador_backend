<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Crear Cuenta</h2>
                <a href="/" class="btn btn-outline-secondary btn-sm">← Volver al Login</a>
            </div>

            <?php if (isset(session()->validation)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= session()->validation->listErrors() ?>
                </div>
            <?php endif; ?>

            <form action="/user/store" method="post">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="firstname" class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="firstname" value="<?= old('firstname') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lastname" class="form-label">Apellido</label>
                        <input type="text" class="form-control" name="lastname" value="<?= old('lastname') ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control" name="email" value="<?= old('email') ?>" required>
                    <div class="form-text">Este será tu usuario para iniciar sesión.</div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="password" required minlength="6">
                    <div class="form-text">Debe tener al menos 6 caracteres.</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">Registrarme</button>
                </div>
            </form>
        </div>
    </div>
</div>
