<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? $_POST['id_tienda'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php?msg=' . urlencode('Tienda no encontrada.'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        header('Location: index.php?msg=' . urlencode('Tienda eliminada correctamente.'));
        exit;
    } catch (PDOException $e) {
        $error = 'No se puede eliminar esta tienda porque tiene ventas o registros relacionados en la base de datos.';
    }
}

$basePath = '../../';
$paginaActual = 'tiendas';
$tituloPagina = 'Eliminar Tienda';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-danger col-lg-6 mx-auto">
    <div class="card-header bg-danger text-white fw-bold">Confirmar Eliminación</div>
    <div class="card-body">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <p>¿Seguro que deseas eliminar la tienda <strong><?= htmlspecialchars($tienda['nombre_tienda']) ?></strong> (ID: <code><?= htmlspecialchars($tienda['id_tienda']) ?></code>)?</p>

        <form method="POST" class="d-flex gap-2">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
            <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>