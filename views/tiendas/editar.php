<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php?msg=' . urlencode('Tienda no encontrada.'));
    exit;
}

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = $tiendaModel->update($id, $_POST);
    if (empty($errores)) {
        header('Location: index.php?msg=' . urlencode('Tienda actualizada correctamente.'));
        exit;
    }
    $tienda = array_merge($tienda, $_POST);
}

$basePath = '../../';
$paginaActual = 'tiendas';
$tituloPagina = 'Editar Tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-white fw-bold">Editar Tienda #<?= htmlspecialchars($tienda['id_tienda']) ?></div>
    <div class="card-body">
        <?php if (!empty($errores)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errores as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">ID Tienda</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($tienda['id_tienda']) ?>" readonly>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nombre de la Tienda *</label>
                    <input type="text" name="nombre_tienda" maxlength="40" required class="form-control"
                           value="<?= htmlspecialchars($tienda['nombre_tienda'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" maxlength="40" class="form-control"
                           value="<?= htmlspecialchars($tienda['direcc_tienda'] ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" maxlength="20" class="form-control"
                           value="<?= htmlspecialchars($tienda['ciudad'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" maxlength="2" class="form-control"
                           value="<?= htmlspecialchars($tienda['estado'] ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" maxlength="20" class="form-control"
                           value="<?= htmlspecialchars($tienda['pais'] ?? '') ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Actualizar Tienda</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>