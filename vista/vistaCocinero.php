<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Vista de Cocinero - Donde Patty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
</head>
<body class="bg-light">

<?php 
require_once "../controlador/controladorCocinero.php"; 
?>

<div class="d-flex min-vh-100">
    <!-- Sidebar -->
    <aside class="d-flex flex-column p-3 bg-dark text-white vh-100 position-sticky top-0" style="width: 250px;">
        <div class="mb-4">
            <h5 class="mb-3 text-white">Cocinero</h5>
        </div>
        <nav class="nav flex-column">
            <a href="?seccion=comandas" class="nav-link <?= $seccion=='comandas' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="material-symbols-outlined me-3 fs-5">receipt_long</span> Comandas
            </a>
            <a href="?seccion=menu" class="nav-link <?= $seccion=='menu' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="material-symbols-outlined me-3 fs-5" style="font-variation-settings:'FILL' 0;">restaurant_menu</span> Menú
            </a>
        </nav>
        <hr class="text-white mt-auto">
        <a href="../controlador/controladorCerrarSesion.php" class="btn btn-danger w-100 mt-auto">Cerrar Sesión</a>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1 p-4">
        <?php if ($seccion === 'menu'): ?>
            <?php if (!empty($insumosCocina)): ?>
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                        <span>Insumos disponibles</span>
                    </div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Insumo</th>
                                        <th>Unidad</th>
                                        <th class="text-end">Stock</th>
                                        <th class="text-end">Mínimo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($insumosCocina as $ins): ?>
                                        <?php $bajo = $ins['stock_actual'] <= $ins['stock_minimo']; ?>
                                        <tr class="<?= $bajo ? 'table-warning' : '' ?>">
                                            <td><?= htmlspecialchars($ins['nombre']) ?></td>
                                            <td><?= htmlspecialchars($ins['unidad']) ?></td>
                                            <td class="text-end"><?= $ins['stock_actual'] ?></td>
                                            <td class="text-end"><?= $ins['stock_minimo'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <!-- SECCIÓN MENÚ -->
            <div class="row g-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h3 class="mb-0"><?= $id_producto ? "Editar Plato" : "Añadir Plato al Menú" ?></h3>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input type="hidden" name="id_producto" value="<?= htmlspecialchars($id_producto) ?>">
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nombre" class="form-label">Nombre del Plato</label>
                                        <input type="text" id="nombre" name="nombre" class="form-control" 
                                               value="<?= htmlspecialchars($nombre) ?>" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="precio" class="form-label">Precio (S/.)</label>
                                        <input type="number" step="0.01" id="precio" name="precio" class="form-control" 
                                               value="<?= htmlspecialchars($precio) ?>" required />
                                    </div>
                                </div>

                                <div class="row g-3 mt-3">
                                    <div class="col-md-6">
                                        <label for="categoria" class="form-label">Categoría</label>
                                        <input type="text" id="categoria" name="categoria" class="form-control" 
                                               value="<?= htmlspecialchars($categoria) ?>" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Estado</label>
                                        <div class="form-check">
                                            <input type="checkbox" id="activo" name="activo" class="form-check-input" 
                                                   value="1" <?= $activo ? 'checked' : '' ?> />
                                            <label class="form-check-label" for="activo">Activo en menú</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <label for="descripcion" class="form-label">Descripción</label>
                                    <textarea id="descripcion" name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($descripcion) ?></textarea>
                                </div>

                                <div class="mt-4">
                                    <?php if ($id_producto): ?>
                                        <button type="submit" name="update" class="btn btn-warning me-2">Actualizar Plato</button>
                                        <a href="?seccion=menu" class="btn btn-secondary">Cancelar</a>
                                    <?php else: ?>
                                        <button type="submit" name="add" class="btn btn-success me-2">Añadir Plato</button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Lista de Platos del Menú -->
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">Menú Actual (<?= count($productos) ?> platos)</h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <?php if (!empty($productos)): ?>
                                    <?php foreach ($productos as $producto): ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card h-100 shadow-sm">
                                                <div class="card-body">
                                                    <h5 class="card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
                                                    <p class="card-text text-success fw-bold fs-4">S/. <?= number_format($producto['precio'], 2) ?></p>
                                                    <p class="card-text small"><?= htmlspecialchars($producto['descripcion']) ?></p>
                                                    <p class="text-muted small mb-2"><?= htmlspecialchars($producto['categoria']) ?></p>
                                                    <div class="d-flex gap-1">
                                                        <span class="badge <?= $producto['activo'] ? 'bg-success' : 'bg-secondary' ?>">
                                                            <?= $producto['activo'] ? 'Activo' : 'Inactivo' ?>
                                                        </span>
                                                        <a href="?seccion=menu&edit=<?= $producto['id_producto'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                                        <form method="POST" style="display:inline" class="ms-1" 
                                                              onsubmit="return confirm('¿Eliminar <?= htmlspecialchars($producto['nombre']) ?>?');">
                                                            <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
                                                            <button type="submit" name="delete" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <h5 class="text-muted">No hay platos en el menú</h5>
                                            <p class="text-muted">Añade el primer plato usando el formulario arriba</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- SECCIÓN COMANDAS -->
            <div class="row g-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        
                    </div>

                    <div id="comandas-container" class="row g-4">
                        <?php if (!empty($comandas)): ?>
                            <?php foreach ($comandas as $comanda): ?>
                                <?php
                                    $estado = $comanda['estado'];  // pendiente_cocina / en_preparacion / listo
                                    $badgeClass =
                                        $estado === 'pendiente' ? 'bg-warning text-dark' :
                                        ($estado === 'en_preparacion' ? 'bg-primary' : 'bg-success');
                                    $textoEstado =
                                        $estado === 'pendiente' ? 'Pendiente' :
                                        ($estado === 'en_preparacion' ? 'En preparación' : 'Listo');
                                ?>
                                <div class="col-md-4 comanda-card" data-estado="<?= $estado ?>">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <div>
                                                <?= htmlspecialchars($comanda['nombre_cliente'] ?? 'Walk-in') ?>
                                                <strong> - <?= htmlspecialchars($comanda['nombre_mesa']) ?></strong><br>
                                                <small>Pedido #<?= $comanda['id_pedido'] ?></small>
                                            </div>
                                            <span class="badge <?= $badgeClass ?>"><?= $textoEstado ?></span>
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-unstyled mb-3">
                                                <?php foreach ($detallesComanda[$comanda['id_pedido']] as $item): ?>
                                                    <li class="mb-1">
                                                        <strong><?= $item['cantidad'] ?>x</strong>
                                                        <?= htmlspecialchars($item['nombre']) ?>
                                                        <?php if (!empty($item['nota'])): ?>
                                                            <small class="text-muted">(<?= htmlspecialchars($item['nota']) ?>)</small>
                                                        <?php endif; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                            <p class="mb-1"><small>Hora: <?= $comanda['fecha_hora'] ?></small></p>
                                            <p class="fw-bold mb-0">Total: S/. <?= number_format($comanda['total'], 2) ?></p>
                                        </div>
                                        <div class="card-footer d-flex justify-content-between">
                                            <!-- Botón para pasar a EN PREPARACIÓN -->
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="id_pedido" value="<?= $comanda['id_pedido'] ?>">
                                                <input type="hidden" name="nuevo_estado" value="en_preparacion">
                                                <button type="submit" name="cambiar_estado_pedido"
                                                        class="btn btn-sm btn-outline-primary">
                                                    Marcar en preparación
                                                </button>
                                            </form>
                                            <!-- Botón para pasar a LISTO -->
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="id_pedido" value="<?= $comanda['id_pedido'] ?>">
                                                <input type="hidden" name="nuevo_estado" value="listo">
                                                <button type="submit" name="cambiar_estado_pedido"
                                                        class="btn btn-sm btn-outline-success">
                                                    Marcar listo
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="text-center py-5 bg-light rounded p-4">
                                    <span class="material-symbols-outlined fs-1 text-muted mb-3 d-block">receipt_long</span>
                                    <h5 class="text-muted">No hay comandas activas</h5>
                                    <p class="text-muted">Las comandas aparecerán aquí cuando el mesero las envíe a cocina.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('input[name="statusFilter"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const estadoFiltro = this.value; // '' para "Todos"
        document.querySelectorAll('.comanda-card').forEach(card => {
            card.style.display =
                (estadoFiltro === '' || card.dataset.estado === estadoFiltro)
                    ? ''
                    : 'none';
        });
    });
});
</script>

</body>
</html>
