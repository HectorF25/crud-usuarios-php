<?php
require_once 'db.php';

$db = getDB();
$mensaje = '';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: index.php?msg=eliminado");
    exit;
}

if (isset($_GET['msg'])) {
    $msgs = [
        'creado'    => ['tipo' => 'success', 'texto' => 'Usuario creado correctamente.'],
        'editado'   => ['tipo' => 'success', 'texto' => 'Usuario actualizado correctamente.'],
        'eliminado' => ['tipo' => 'danger',  'texto' => 'Usuario eliminado.'],
    ];
    if (isset($msgs[$_GET['msg']])) {
        $mensaje = $msgs[$_GET['msg']];
    }
}

$usuarios = $db->query("SELECT * FROM usuarios ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark">
            <i class="bi bi-people-fill text-primary me-2"></i>Gestión de Usuarios
        </h1>
        <a href="create.php" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Nuevo Usuario
        </a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $mensaje['tipo'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($mensaje['texto']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php if (empty($usuarios)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-2">No hay usuarios registrados aún.</p>
                    <a href="create.php" class="btn btn-outline-primary btn-sm">Crear el primero</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Fecha Registro</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $u): ?>
                                <tr>
                                    <td class="text-muted"><?= $u['id'] ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($u['nombre']) ?></td>
                                    <td><?= htmlspecialchars($u['email']) ?></td>
                                    <td><?= htmlspecialchars($u['telefono'] ?? '-') ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-warning me-1">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="index.php?delete=<?= $u['id'] ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('¿Eliminar a <?= htmlspecialchars(addslashes($u['nombre'])) ?>?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-footer text-muted small">
            Total: <?= count($usuarios) ?> usuario(s)
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
