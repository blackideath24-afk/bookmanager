<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = $tiendaModel->create($_POST);
    if (empty($errores)) {
        header('Location: index.php?msg=' . urlencode('Tienda creada correctamente.'));
        exit;
    }
}

$basePath = '../../';
$paginaActual = 'tiendas';
$tituloPagina = 'Nueva Tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-8 mx-auto">
    <div class="card-header bg-white fw-bold">Registrar Nueva Tienda</div>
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
                    <label class="form-label">ID Tienda (máx. 4) *</label>
                    <input type="text" name="id_tienda" maxlength="4" required class="form-control"
                           value="<?= htmlspecialchars($_POST['id_tienda'] ?? '') ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nombre de la Tienda *</label>
                    <input type="text" name="nombre_tienda" maxlength="40" required class="form-control"
                           value="<?= htmlspecialchars($_POST['nombre_tienda'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" maxlength="40" class="form-control"
                           value="<?= htmlspecialchars($_POST['direcc_tienda'] ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" maxlength="20" class="form-control"
                           value="<?= htmlspecialchars($_POST['ciudad'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" maxlength="2" class="form-control" placeholder="CA"
                           value="<?= htmlspecialchars($_POST['estado'] ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" maxlength="20" class="form-control"
                           value="<?= htmlspecialchars($_POST['pais'] ?? '') ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar Tienda</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>