<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas      = $tiendaModel->countAll();
$totalTitulos      = $tituloModel->countAll();
$totalPublicadores = $tituloModel->countPublicadores();
$titulos           = $tituloModel->getAll();

$totalVentas = 0;
$labelsChart = [];
$ventasChart = [];
$preciosChart = [];

foreach ($titulos as $lib) {
    $ventas = (int) ($lib['total_ventas'] ?? 0);
    $precio = (float) ($lib['precio'] ?? 0);
    $totalVentas += $ventas;

    $nombreCorto = mb_strlen($lib['titulo']) > 20
        ? mb_substr($lib['titulo'], 0, 20) . '...'
        : $lib['titulo'];

    $labelsChart[]  = $nombreCorto;
    $ventasChart[]  = $ventas;
    $preciosChart[] = $precio;
}

$basePath     = './';
$paginaActual = 'inicio';
$tituloPagina = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<!-- CSS para Simple-DataTables (igual al Preview de SB Admin) -->
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">

<ol class="breadcrumb mb-4 bg-light p-2 px-3 rounded">
    <li class="breadcrumb-item active">Panel de Control — BookManager</li>
</ol>

<!-- 4 Tarjetas de colores sólidos estilo SB Admin -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-75">Tiendas Registradas</div>
                    <div class="fs-3 fw-bold"><?= $totalTiendas ?></div>
                </div>
                <i class="bi bi-shop fs-1 opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/tiendas/index.php">Ver Tiendas</a>
                <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-75">Editoriales Activas</div>
                    <div class="fs-3 fw-bold"><?= $totalPublicadores ?></div>
                </div>
                <i class="bi bi-building fs-1 opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/titulos/crear.php">Asignar a Título</a>
                <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-75">Títulos en Catálogo</div>
                    <div class="fs-3 fw-bold"><?= $totalTitulos ?></div>
                </div>
                <i class="bi bi-journal-bookmark fs-1 opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/titulos/index.php">Ver Títulos</a>
                <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-75">Unidades Vendidas</div>
                    <div class="fs-3 fw-bold"><?= number_format($totalVentas) ?></div>
                </div>
                <i class="bi bi-graph-up-arrow fs-1 opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/titulos/index.php">Ver Detalles</a>
                <div class="small text-white"><i class="bi bi-chevron-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Gráficos con datos reales de dblibreria -->
<div class="row">
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-bar-chart-fill me-1"></i>
                Ventas por Título
            </div>
            <div class="card-body">
                <canvas id="ventasChart" width="100%" height="45"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-graph-up me-1"></i>
                Precio por Título ($)
            </div>
            <div class="card-body">
                <canvas id="preciosChart" width="100%" height="45"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabla DataTable con catálogo real -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-1"></i> Catálogo Reciente de Libros</span>
        <div class="d-flex gap-2">
            <a href="views/tiendas/crear.php" class="btn btn-sm btn-primary">+ Nueva Tienda</a>
            <a href="views/titulos/crear.php" class="btn btn-sm btn-success">+ Nuevo Título</a>
        </div>
    </div>
    <div class="card-body">
        <table id="datatablesSimple" class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($titulos as $lib): ?>
                    <tr>
                        <td><?= htmlspecialchars($lib['id_titulo']) ?></td>
                        <td><?= htmlspecialchars($lib['titulo']) ?></td>
                        <td><?= htmlspecialchars($lib['tipo'] ?? '') ?></td>
                        <td><?= htmlspecialchars($lib['nombre_pub'] ?? $lib['id_pub'] ?? 'N/A') ?></td>
                        <td><?= $lib['precio'] !== null ? '$' . number_format((float) $lib['precio'], 2) : 'N/A' ?></td>
                        <td><?= number_format((int) ($lib['total_ventas'] ?? 0)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script>
    const labels = <?= json_encode($labelsChart, JSON_UNESCAPED_UNICODE) ?>;
    const ventas = <?= json_encode($ventasChart) ?>;
    const precios = <?= json_encode($preciosChart) ?>;

    new Chart(document.getElementById('ventasChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Ventas',
                backgroundColor: 'rgba(13, 110, 253, 0.85)',
                borderColor: 'rgba(13, 110, 253, 1)',
                data: ventas
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('preciosChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Precio ($)',
                borderColor: 'rgba(25, 135, 84, 1)',
                backgroundColor: 'rgba(25, 135, 84, 0.15)',
                fill: true,
                tension: 0.3,
                data: precios
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    const tabla = document.getElementById('datatablesSimple');
    if (tabla) {
        new simpleDatatables.DataTable(tabla, {
            labels: {
                placeholder: 'Buscar...',
                perPage: 'registros por página',
                noRows: 'No hay títulos registrados',
                info: 'Mostrando {start} a {end} de {rows} registros'
            }
        });
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>