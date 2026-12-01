<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$basePath = '../../';
$paginaActual = 'titulos';
$tituloPagina = 'Gestión de Títulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Catálogo de Títulos (Libros)</h4>
    <a href="crear.php" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i> Nuevo Título
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($titulos)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No hay títulos registrados.</td></tr>
            <?php else: ?>
                <?php foreach ($titulos as $lib): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($lib['id_titulo']) ?></span></td>
                        <td class="fw-semibold"><?= htmlspecialchars($lib['titulo']) ?></td>
                        <td><?= htmlspecialchars($lib['tipo'] ?? '') ?></td>
                        <td><?= htmlspecialchars($lib['nombre_pub'] ?? $lib['id_pub'] ?? 'N/A') ?></td>
                        <td><?= $lib['precio'] !== null ? '$' . number_format((float) $lib['precio'], 2) : 'N/A' ?></td>
                        <td><?= $lib['total_ventas'] !== null ? (int) $lib['total_ventas'] : 0 ?></td>
                        <td class="text-end text-nowrap">
                            <a href="editar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i> Editar
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>