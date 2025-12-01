<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; }
        h1 { text-align: center; color: #333; }
        .meta { text-align: center; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; }
        .thumb { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Catálogo de Imágenes</h1>
    <div class="meta">Usuario: <?= esc($user_name) ?> | Fecha: <?= date('d/m/Y') ?></div>

    <table>
        <thead>
            <tr>
                <th width="100">Vista Previa</th>
                <th>Detalles del Archivo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($images as $img): ?>
                <tr>
                    <td style="text-align: center;">
                        <?php 
                        $path = FCPATH . 'uploads/' . $img['file_name'];
                        if (file_exists($path)) {
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                            echo '<img src="' . $base64 . '" class="thumb">';
                        } else {
                            echo 'No disponible';
                        }
                        ?>
                    </td>
                    <td>
                        <strong>Nombre:</strong> <?= esc($img['file_name']) ?><br>
                        <strong>Tipo:</strong> <?= esc($img['file_type']) ?><br>
                        <strong>Fecha:</strong> <?= esc($img['created_at']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
