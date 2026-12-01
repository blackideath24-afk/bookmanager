<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$basePath = '../../';
$paginaActual = 'tiendas';
$tituloPagina = 'Gestión de Tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0 fw-bold">Listado de Tiendas</h4>
    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nueva Tienda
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
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($tiendas)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No hay tiendas registradas.</td></tr>
            <?php else: ?>
                <?php foreach ($tiendas as $t): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($t['id_tienda']) ?></span></td>
                        <td class="fw-semibold"><?= htmlspecialchars($t['nombre_tienda'] ?? '') ?></td>
                        <td><?= htmlspecialchars($t['direcc_tienda'] ?? '') ?></td>
                        <td><?= htmlspecialchars($t['ciudad'] ?? '') ?></td>
                        <td><?= htmlspecialchars($t['estado'] ?? '') ?></td>
                        <td><?= htmlspecialchars($t['pais'] ?? '') ?></td>
                        <td class="text-end">
                            <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil-square"></i> Editar
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-danger">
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