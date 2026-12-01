<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? $_POST['id_titulo'] ?? '';
$libro = $tituloModel->getById($id);

if (!$libro) {
    header('Location: index.php?msg=' . urlencode('Título no encontrado.'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tituloModel->delete($id);
        header('Location: index.php?msg=' . urlencode('Título eliminado correctamente.'));
        exit;
    } catch (PDOException $e) {
        $error = 'No se puede eliminar este título porque tiene autores o ventas asociadas en la base de datos.';
    }
}

$basePath = '../../';
$paginaActual = 'titulos';
$tituloPagina = 'Eliminar Título';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-danger col-lg-6 mx-auto">
    <div class="card-header bg-danger text-white fw-bold">Confirmar Eliminación</div>
    <div class="card-body">
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <p>¿Seguro que deseas eliminar el título <strong><?= htmlspecialchars($libro['titulo']) ?></strong> (ID: <code><?= htmlspecialchars($libro['id_titulo']) ?></code>)?</p>

        <form method="POST" class="d-flex gap-2">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($libro['id_titulo']) ?>">
            <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>