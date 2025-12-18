<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mi panel de cliente - Donde Patty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600&display=swap" rel="stylesheet" />
</head>
<body class="bg-light">

<?php require_once "../controlador/controladorCliente.php"; ?>

<div class="container py-4">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Mi cuenta</h2>
            <small class="text-muted">Panel de cliente</small>
        </div>
        <a href="../controlador/controladorCerrarSesion.php" class="btn btn-outline-danger btn-sm">
            Cerrar sesión
        </a>
    </div>

    <!-- Datos del cliente -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-1">
                    <?= htmlspecialchars($clienteActual['nombre'] ?? 'Cliente') ?>
                </h5>
                <p class="mb-0 text-muted">
                    Rol: <span class="badge bg-primary">Cliente</span>
                </p>
                <?php if (!empty($clienteActual['fecha_creacion'])): ?>
                    <small class="text-muted">
                        Registrado desde: <?= htmlspecialchars($clienteActual['fecha_creacion']) ?>
                    </small>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Resumen -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="material-symbols-outlined me-3 text-primary">receipt_long</span>
                    <div>
                        <div class="text-muted small">Pedidos realizados</div>
                        <div class="h4 mb-0"><?= $resumenCliente['total_pedidos'] ?? 0 ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="material-symbols-outlined me-3 text-success">payments</span>
                    <div>
                        <div class="text-muted small">Total consumido</div>
                        <div class="h4 mb-0">
                            S/. <?= number_format($resumenCliente['total_consumido'] ?? 0, 2) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <span class="material-symbols-outlined me-3 text-warning">schedule</span>
                    <div>
                        <div class="text-muted small">Último pedido</div>
                        <div class="mb-0">
                            <?= !empty($resumenCliente['ultima_fecha'])
                                ? htmlspecialchars($resumenCliente['ultima_fecha'])
                                : 'Sin pedidos aún' ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historial de pedidos -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Mis pedidos</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($pedidosCliente)): ?>
                <div class="accordion" id="accordionPedidos">
                    <?php foreach ($pedidosCliente as $index => $p): ?>
                        <?php
                        $estado = $p['estado'];
                        $badgeClass = match($estado) {
                            'pendiente'      => 'bg-warning text-dark',
                            'en_preparacion' => 'bg-primary',
                            'listo'          => 'bg-success',
                            'entregado'      => 'bg-info',
                            'para_cobrar'    => 'bg-info text-dark',
                            'cobrado'        => 'bg-success',
                            default          => 'bg-secondary'
                        };
                        $textoEstado = match($estado) {
                            'pendiente'      => 'Pendiente',
                            'en_preparacion' => 'En preparación',
                            'listo'          => 'Listo',
                            'entregado'      => 'Entregado',
                            'para_cobrar'    => 'Para cobrar',
                            'cobrado'        => 'Cobrado',
                            default          => ucfirst($estado)
                        };
                        $collapseId = "pedido".$p['id_pedido'];
                        ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading<?= $collapseId ?>">
                                <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse<?= $collapseId ?>"
                                        aria-expanded="false"
                                        aria-controls="collapse<?= $collapseId ?>">
                                    <div class="w-100 d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Pedido #<?= $p['id_pedido'] ?></strong>
                                            <small class="d-block text-muted"><?= $p['fecha_hora'] ?></small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge <?= $badgeClass ?> mb-1"><?= $textoEstado ?></span><br>
                                            <span class="fw-bold">
                                                Total: S/. <?= number_format($p['total'], 2) ?>
                                            </span>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse<?= $collapseId ?>" class="accordion-collapse collapse"
                                 aria-labelledby="heading<?= $collapseId ?>"
                                 data-bs-parent="#accordionPedidos">
                                <div class="accordion-body">
                                    <?php if (!empty($detallesPedidosCliente[$p['id_pedido']])): ?>
                                        <ul class="list-unstyled mb-3">
                                            <?php foreach ($detallesPedidosCliente[$p['id_pedido']] as $item): ?>
                                                <li class="mb-1">
                                                    <strong><?= $item['cantidad'] ?>x</strong>
                                                    <?= htmlspecialchars($item['nombre_producto']) ?>
                                                    <span class="float-end">
                                                        S/. <?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?>
                                                    </span><br>
                                                    <?php if (!empty($item['nota'])): ?>
                                                        <small class="text-muted">(<?= htmlspecialchars($item['nota']) ?>)</small>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-muted mb-0">Sin detalles disponibles.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">Aún no has realizado ningún pedido.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
