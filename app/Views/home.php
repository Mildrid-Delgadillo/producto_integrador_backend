<?php
// app/Views/home.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h2 class="mb-4 text-center">Iniciar sesión</h2>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php 
            // Mostrar errores de validación
            if (isset(session()->validation)): 
            ?>
                <div class="alert alert-danger" role="alert">
                    <?= session()->validation->listErrors() ?>
                </div>
            <?php endif; ?>

            <?php 
            // Mostrar error de credenciales incorrectas
            if(session()->getFlashdata('login_error')): 
            ?>
                <div class="alert alert-danger" role="alert">
                    <?= session()->getFlashdata('login_error') ?>
                </div>
            <?php endif; ?>

            <form action="/user/login" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?= old('email') ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Entrar</button>
                </div>
            </form>

            <hr class="my-4">

            <div class="text-center">
                <p class="mb-2">¿No tienes una cuenta?</p>
                <a href="/user/create" class="btn btn-outline-secondary">Crear usuario nuevo</a>
            </div>
            </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
