<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = $tituloModel->create($_POST);
    if (empty($errores)) {
        header('Location: index.php?msg=' . urlencode('Título creado correctamente.'));
        exit;
    }
}

$basePath = '../../';
$paginaActual = 'titulos';
$tituloPagina = 'Nuevo Título';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-0 col-lg-9 mx-auto">
    <div class="card-header bg-white fw-bold">Registrar Nuevo Título</div>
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
                <div class="col-md-3">
                    <label class="form-label">ID Título (máx. 6) *</label>
                    <input type="text" name="id_titulo" maxlength="6" required class="form-control" placeholder="BK1001"
                           value="<?= htmlspecialchars($_POST['id_titulo'] ?? '') ?>">
                </div>
                <div class="col-md-9">
                    <label class="form-label">Nombre del Título *</label>
                    <input type="text" name="titulo" maxlength="80" required class="form-control"
                           value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipo / Categoría</label>
                    <input type="text" name="tipo" maxlength="12" class="form-control" placeholder="business"
                           value="<?= htmlspecialchars($_POST['tipo'] ?? 'UNDECIDED') ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Editorial (Publicador) *</label>
                    <select name="id_pub" required class="form-select">
                        <option value="">-- Seleccione una editorial --</option>
                        <?php foreach ($publicadores as $pub): ?>
                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>"
                                <?= (($_POST['id_pub'] ?? '') === $pub['id_pub']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pub['nombre_pub']) ?> (<?= htmlspecialchars($pub['id_pub']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Precio ($)</label>
                    <input type="number" step="0.01" min="0" name="precio" class="form-control"
                           value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Avance ($)</label>
                    <input type="number" step="0.01" min="0" name="avance" class="form-control"
                           value="<?= htmlspecialchars($_POST['avance'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Ventas</label>
                    <input type="number" min="0" name="total_ventas" class="form-control"
                           value="<?= htmlspecialchars($_POST['total_ventas'] ?? '0') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha Publicación</label>
                    <input type="date" name="fecha_pub" class="form-control"
                           value="<?= htmlspecialchars($_POST['fecha_pub'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-9">
                    <label class="form-label">Notas</label>
                    <input type="text" name="notas" maxlength="200" class="form-control"
                           value="<?= htmlspecialchars($_POST['notas'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select">
                        <option value="1" <?= (($_POST['contrato'] ?? '1') === '1') ? 'selected' : '' ?>>Sí (1)</option>
                        <option value="0" <?= (($_POST['contrato'] ?? '1') === '0') ? 'selected' : '' ?>>No (0)</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Guardar Título</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>