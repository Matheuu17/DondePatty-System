<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Vista Cajero - Donde Patty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
</head>
<body class="bg-light">

<?php
require_once "../controlador/controladorCajero.php";
?>

<div class="d-flex min-vh-100">
    <!-- Sidebar -->
    <aside class="d-flex flex-column p-3 bg-dark text-white vh-100 position-sticky top-0" style="width: 250px;">
        <div class="mb-4">
            <h5 class="mb-3 text-white">Cajero</h5>
        </div>
        <nav class="nav flex-column">
            <a href="?seccion=pedidosPorCobrar" class="nav-link <?= $seccion == 'pedidosPorCobrar' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="material-symbols-outlined me-3 fs-5">receipt_long</span> Pedidos por Cobrar
            </a>
            <a href="?seccion=pedidosCobrados" class="nav-link <?= $seccion == 'pedidosCobrados' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="material-symbols-outlined me-3 fs-5" style="font-variation-settings:'FILL' 0;">history</span> Pedidos Cobrados
            </a>
        </nav>
        <hr class="text-white mt-auto">
        <a href="../controlador/controladorCerrarSesion.php" class="btn btn-danger w-100 mt-auto">Cerrar Sesión</a>
    </aside>

    <!-- Main -->
    <main class="flex-grow-1 p-4">
        <?php if ($seccion === 'pedidosCobrados'): ?>
            <!-- SECCIÓN PEDIDOS COBRADOS -->
            <h2 class="mb-4">Historial de pedidos cobrados</h2>

            <div class="row g-4">
                <?php if (!empty($pedidosCobrados)): ?>
                    <?php foreach ($pedidosCobrados as $pedido): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <?= htmlspecialchars($pedido['nombre_cliente'] ?? 'Walk-in') ?>
                                        <strong><?= htmlspecialchars($pedido['nombre_mesa']) ?></strong><br>
                                        <small>Pedido #<?= $pedido['id_pedido'] ?></small>
                                    </div>
                                    <span class="badge bg-success">Cobrado</span>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-3">
                                        <?php foreach ($detallesPedidos[$pedido['id_pedido']] as $item): ?>
                                            <li class="mb-1">
                                                <strong><?= $item['cantidad'] ?>x</strong>
                                                <?= htmlspecialchars($item['nombre']) ?>
                                                <span class="float-end">
                                                    S/. <?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?>
                                                </span><br>
                                                <?php if (!empty($item['nota'])): ?>
                                                    <small class="text-muted">(<?= htmlspecialchars($item['nota']) ?>)</small>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <p class="mb-1"><small>Hora: <?= $pedido['fecha_hora'] ?></small></p>
                                    <p class="fw-bold mb-0">Total: S/. <?= number_format($pedido['total'], 2) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5 bg-light rounded p-4">
                            <h5 class="text-muted">No hay pedidos cobrados</h5>
                            <p class="text-muted">Los pedidos que ya se han cobrado aparecerán aquí.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- SECCIÓN PEDIDOS POR COBRAR (por defecto) -->
            <h2 class="mb-4">Pedidos para cobrar</h2>

            <div class="row g-4">
                <?php if (!empty($pedidosParaCobrar)): ?>
                    <?php foreach ($pedidosParaCobrar as $pedido): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <?= htmlspecialchars($pedido['nombre_cliente'] ?? 'Walk-in') ?>
                                        <strong> - <?= htmlspecialchars($pedido['nombre_mesa']) ?></strong><br>
                                        <small>Pedido #<?= $pedido['id_pedido'] ?></small>
                                    </div>
                                    <span class="badge bg-info text-dark">Para cobrar</span>    
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-3">
                                        <?php foreach ($detallesPedidos[$pedido['id_pedido']] as $item): ?>
                                            <li class="mb-1">
                                                <strong><?= $item['cantidad'] ?>x</strong>
                                                <?= htmlspecialchars($item['nombre']) ?>
                                                <span class="float-end">
                                                    S/. <?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?>
                                                </span><br>
                                                <?php if (!empty($item['nota'])): ?>
                                                    <small class="text-muted">(<?= htmlspecialchars($item['nota']) ?>)</small>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <p class="mb-1"><small>Hora: <?= $pedido['fecha_hora'] ?></small></p>
                                    <p class="fw-bold mb-0">Total: S/. <?= number_format($pedido['total'], 2) ?></p>
                                </div>
                                <div class="card-footer d-flex justify-content-end">
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="id_pedido" value="<?= $pedido['id_pedido'] ?>">
                                        <button type="submit" name="cobrar_pedido" class="btn btn-success">
                                            Cobrar y liberar mesa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5 bg-light rounded p-4">
                            <h5 class="text-muted">No hay pedidos pendientes de cobro</h5>
                            <p class="text-muted">Cuando el mesero marque un pedido como "para cobrar" aparecerá aquí.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
