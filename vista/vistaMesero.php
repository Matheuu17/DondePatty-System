<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Vista Mesero - Donde Patty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600&display=swap" rel="stylesheet" />
    <style>
        .btn-mesa { transition: all 0.2s ease; min-height: 80px; }
        .btn-mesa.libre { box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3); }
        .btn-mesa.libre:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(40, 167, 69, 0.4); }
        .btn-mesa.ocupada { box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3); }
        .btn-mesa.ocupada:hover { box-shadow: 0 4px 16px rgba(255, 193, 7, 0.4); }
        .pedido-card { transition: transform 0.2s; }
        .pedido-card:hover { transform: translateY(-4px); }
        .header-gradient { color: white !important; }
    </style>
</head>
<body class="bg-light">

<?php require_once "../controlador/controladorMesero.php"; ?>

<div class="d-flex min-vh-100">
    <!-- SIDEBAR -->
    <aside class="d-flex flex-column p-3 bg-dark text-white vh-100 position-sticky top-0" style="width: 250px;">
        <div class="mb-4">
            <h5 class="mb-3 text-white">Mesero</h5>
        </div>
        <nav class="nav flex-column">
            <a href="?seccion=mesas" class="nav-link <?= $seccionMesero=='mesas' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="material-symbols-outlined me-3 fs-5">table_restaurant</span> Mesas
            </a>
            <a href="?seccion=pedidos" class="nav-link <?= $seccionMesero=='pedidos' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="material-symbols-outlined me-3 fs-5">receipt_long</span> Mis pedidos
            </a>
        </nav>
        <hr class="text-white mt-auto">
        <a href="../controlador/controladorCerrarSesion.php" class="btn btn-danger w-100 mt-auto">Cerrar Sesión</a>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-grow-1 p-4">
        <?php if ($seccionMesero === 'mesas'): ?>
            <!-- SECCIÓN MESAS -->
            <div class="row g-4">
                <!-- GRID DE MESAS -->
                <div class="col-md-3">
                    <h4 class="mb-3">Mesas Disponibles</h4>
                    <div class="row g-2">
                        <?php foreach ($mesas as $mesa): ?>
                            <?php 
                            $claseBoton = $mesa['estado'] === 'libre' ? 'btn-success' : 'btn-warning text-dark';
                            $icono = $mesa['estado'] === 'libre' ? 'check_circle' : 'person';
                            ?>
                            <div class="col-6">
                                <button type="button"
                                    class="btn <?= $claseBoton ?> w-100 btn-mesa <?= strtolower($mesa['estado']) ?> p-2"
                                    data-idmesa="<?= $mesa['id_mesa'] ?>"
                                    data-nombremesa="<?= htmlspecialchars($mesa['nombre_mesa']) ?>">
                                    <div class="d-flex flex-column align-items-center">
                                        <span class="material-symbols-outlined fs-4 mb-1"><?= $icono ?></span>
                                        <strong><?= htmlspecialchars($mesa['nombre_mesa']) ?></strong>
                                        <small class="<?= $mesa['estado'] === 'libre' ? 'text-white' : 'fw-bold' ?>">
                                            <?= ucfirst($mesa['estado']) ?>
                                        </small>
                                    </div>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- FORMULARIO CENTRAL DE PEDIDO -->
                <div class="col-md-9">
                    <div id="panel-vacio" class="alert alert-secondary text-center py-5">
                        <span class="material-symbols-outlined fs-2 mb-3 d-block text-muted">table_restaurant</span>
                        <h5 class="mb-0">Seleccione una mesa</h5>
                        <p class="text-muted">para crear un nuevo pedido</p>
                    </div>

                    <div id="panel-pedido" class="card d-none">
                        <div class="card-header d-flex justify-content-between align-items-center bg-primary">
                            <h4 class="mb-0 text-white">Nuevo pedido - <span id="tituloMesa"></span></h4>
                            <span class="badge bg-info text-dark">Pendiente de enviar a cocina</span>
                        </div>
                        <div class="card-body">
                            <form id="formPedido" method="post" action="../controlador/controladorMesero.php">
                                <input type="hidden" name="accion" value="crear_pedido">
                                <input type="hidden" name="id_mesa" id="inputIdMesa">

                                <!-- CLIENTE (OPCIONAL) -->
                               <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Cliente</label>
                                        <select name="id_cliente" class="form-select">
                                            <option value="">Cliente walk-in</option>
                                            <?php foreach ($clientes as $cli): ?>
                                                <option value="<?= $cli['id_cliente'] ?>">
                                                    <?= htmlspecialchars($cli['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- PRODUCTOS -->
                                <div class="row g-3">
                                    <!-- SELECCIÓN DE PRODUCTO -->
                                    <div class="col-md-6">
                                        <h6 class="mb-3">Agregar producto</h6>
                                        <div class="mb-3">
                                            <select id="selectProducto" class="form-select">
                                                <option value="">Seleccione un producto</option>
                                                <?php foreach ($productosMenu as $p): ?>
                                                    <option value="<?= $p['id_producto'] ?>"
                                                        data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                                                        data-precio="<?= $p['precio'] ?>">
                                                        <?= htmlspecialchars($p['nombre']) ?> - S/. <?= number_format($p['precio'],2) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="row g-2 mb-3">
                                            <div class="col-4">
                                                <input type="number" id="inputCantidad" min="1" value="1" class="form-control form-control-sm" />
                                            </div>
                                            <div class="col-8">
                                                <input type="text" id="inputNota" placeholder="Sin cebolla, poco cocido..." class="form-control form-control-sm" />
                                            </div>
                                        </div>
                                        <button type="button" id="btnAgregarItem" class="btn btn-outline-primary w-100">
                                            <span class="material-symbols-outlined me-2">add</span>Añadir al pedido
                                        </button>
                                    </div>

                                    <!-- DETALLE DEL PEDIDO -->
                                    <div class="col-md-6">
                                        <h6 class="mb-3">Pedido actual</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped align-middle" id="tablaItems">
                                                <thead>
                                                    <tr>
                                                        <th>Plato</th>
                                                        <th class="text-end">Cant.</th>
                                                        <th class="text-end">Subtotal</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                                <tfoot>
                                                    <tr class="table-dark">
                                                        <th>Total:</th>
                                                        <th id="celdaTotal" colspan="3" class="text-end fw-bold fs-5 text-success">S/. 0.00</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- BOTONES DE ACCIÓN -->
                                <hr class="my-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" id="btnCancelar" class="btn btn-secondary">
                                        <span class="material-symbols-outlined me-2">close</span>Cancelar
                                    </button>
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <span class="material-symbols-outlined me-2">send</span>Enviar a Cocina
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($seccionMesero === 'pedidos'): ?>
            <!-- SECCIÓN MIS PEDIDOS -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">Mis pedidos</h3>
            </div>

            <div class="row g-4" id="contenedor-pedidos">
                <?php if (!empty($pedidosMesero)): ?>
                    <?php foreach ($pedidosMesero as $p): ?>
                        <?php
                        $estado = $p['estado'];
                        $badgeClass = match($estado) {
                            'pendiente' => 'bg-warning text-dark',
                            'en_preparacion' => 'bg-primary',
                            'listo' => 'bg-success',
                            'entregado' => 'bg-info',
                            'para_cobrar' => 'bg-info text-dark',
                            'cobrado' => 'bg-success',
                            default => 'bg-secondary'
                        };
                        $headerClass = match($estado) {
                            'pendiente' => 'bg-warning',
                            'en_preparacion' => 'bg-primary',
                            'listo' => 'bg-success',
                            'entregado' => 'bg-info bg-opacity-75',
                            'para_cobrar' => 'bg-danger bg-opacity-75',
                            'cobrado' => 'bg-secondary bg-opacity-75',
                            default => 'bg-secondary'
                        };
                        $textoEstado = match($estado) {
                            'pendiente' => '🔥 Pendiente cocina',
                            'en_preparacion' => '🔧 En preparación',
                            'listo' => '✅ Listo',
                            'entregado' => '📦 Entregado',
                            'para_cobrar' => '💰 Para cobrar',
                            'cobrado' => '💲 Cobrado',
                            default => ucfirst($estado)
                        };
                        ?>
                        <div class="col-xl-4 col-lg-6 col-md-12 pedido-card" data-estado="<?= $estado ?>">
                            <div class="card h-100 shadow-sm pedido-card-hover">
                                <!-- HEADER -->
                                    <div class="card-header d-flex justify-content-between align-items-center <?= $headerClass ?>">
                                        <div>
                                            <?= htmlspecialchars($p['nombre_cliente'] ?? 'Walk-in') ?>
                                            <strong class="text-white"> - <?= htmlspecialchars($p['nombre_mesa']) ?></strong><br>
                                            <small class="text-white-50">Pedido #<?= $p['id_pedido'] ?></small>
                                        </div>

                                        <span class="badge <?= $badgeClass ?> fs-6 fw-bold"><?= $textoEstado ?></span>
                                    </div>
                                
                                <!-- BODY -->
                                <div class="card-body py-3">
                                    <?php if (isset($detallesPedidosMesero[$p['id_pedido']])): ?>
                                        <div class="productos-lista mb-3">
                                            <?php foreach ($detallesPedidosMesero[$p['id_pedido']] as $item): ?>
                                                <div class="producto-item py-2 border-bottom border-light">
                                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                                        <strong class="me-2"><?= $item['cantidad'] ?>x</strong>
                                                        <span class="fw-bold text-success small">
                                                            S/. <?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?>
                                                        </span>
                                                    </div>
                                                    <div><?= htmlspecialchars($item['nombre']) ?></div>
                                                    <?php if (!empty($item['nota'])): ?>
                                                        <small class="text-muted d-block">(<?= htmlspecialchars($item['nota']) ?>)</small>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <hr class="my-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">📅 <?= date('H:i', strtotime($p['fecha_hora'])) ?></small>
                                        <span class="h5 fw-bold text-primary mb-0">
                                            S/. <?= number_format($p['total'], 2) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- FOOTER -->
                                <div class="card-footer <?= $estado === 'cob' ? 'bg-success bg-opacity-10 border-danger' : '' ?>">
                                    <?php if (in_array($estado, ['listo', 'entregado'])): ?>
                                        <form method="POST" action="../controlador/controladorMesero.php" class="w-100">
                                            <input type="hidden" name="id_pedido" value="<?= $p['id_pedido'] ?>">
                                            <button type="submit" name="marcar_para_cobrar_mesero" 
                                                    class="btn <?= $estado === 'entregado' ? 'btn-outline-success' : 'btn-success' ?> w-100">
                                                <span class="material-symbols-outlined me-2">payments</span>
                                                Marcar para Cobrar
                                            </button>
                                        </form>
                                    <?php elseif ($estado === 'para_cobrar'): ?>
                                        <div class="text-center py-3">
                                            <span class="material-symbols-outlined fs-2 text-warning mb-2 d-block">account_balance_wallet</span>
                                            <div class="text-warning fw-bold">Esperando cajero</div>
                                        </div>
                                    <?php elseif ($estado === 'cobrado'): ?>
                                        <div class="text-center py-3 text-success">
                                            <span class="material-symbols-outlined fs-2 mb-2 d-block">cancel</span>
                                            <span class="fw-bold">Pedido cobrado</span>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-4 text-muted">
                                            <span class="material-symbols-outlined fs-3 mb-2 d-block">schedule</span>
                                            <div>En <?= str_replace(['🔥', '🔧'], '', $textoEstado) ?></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="text-center py-5 bg-light rounded-4 p-4 shadow-sm">
                            <span class="material-symbols-outlined fs-1 text-muted mb-3 d-block">receipt_long</span>
                            <h5 class="text-muted mb-2">No tienes pedidos activos</h5>
                            <p class="text-muted mb-4">Crea un nuevo pedido desde la sección "Mesas"</p>
                            <a href="?seccion=mesas" class="btn btn-outline-primary">
                                <span class="material-symbols-outlined me-2">table_restaurant</span>Ir a Mesas
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<!-- JAVASCRIPT -->
<script>
let items = [];

// 1. SELECCIONAR MESA
document.querySelectorAll('.btn-mesa').forEach(btn => {
    btn.addEventListener('click', () => {
        const idMesa = btn.dataset.idmesa;
        const nombreMesa = btn.dataset.nombremesa;
        
        document.getElementById('panel-vacio').classList.add('d-none');
        document.getElementById('panel-pedido').classList.remove('d-none');
        
        document.getElementById('tituloMesa').textContent = nombreMesa;
        document.getElementById('inputIdMesa').value = idMesa;
        
        items = [];
        renderItems();
    });
});

// 2. AGREGAR ÍTEM
document.getElementById('btnAgregarItem').addEventListener('click', () => {
    const select = document.getElementById('selectProducto');
    const idProd = select.value;
    if (!idProd) return;
    
    const nombre = select.options[select.selectedIndex].dataset.nombre;
    const precio = parseFloat(select.options[select.selectedIndex].dataset.precio);
    const cantidad = parseInt(document.getElementById('inputCantidad').value) || 1;
    const nota = document.getElementById('inputNota').value || '';
    
    items.push({ id_producto: idProd, nombre, precio, cantidad, nota });
    renderItems();
    
    document.getElementById('inputCantidad').value = 1;
    document.getElementById('inputNota').value = '';
    select.value = '';
});

// 3. RENDER ÍTEMS
function renderItems() {
    const tbody = document.querySelector('#tablaItems tbody');
    tbody.innerHTML = '';
    let total = 0;
    
    items.forEach((it, index) => {
        const sub = it.precio * it.cantidad;
        total += sub;
        
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <strong>${it.nombre}</strong>
                ${it.nota ? `<br><small class="text-muted">(${it.nota})</small>` : ''}
            </td>
            <td class="text-end">${it.cantidad}</td>
            <td class="text-end fw-bold text-success">S/. ${sub.toFixed(2)}</td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarItem(${index})">
                    <span class="material-symbols-outlined">delete</span>
                </button>
            </td>
            <input type="hidden" name="items[${index}][id_producto]" value="${it.id_producto}">
            <input type="hidden" name="items[${index}][cantidad]" value="${it.cantidad}">
            <input type="hidden" name="items[${index}][precio]" value="${it.precio}">
            <input type="hidden" name="items[${index}][nota]" value="${it.nota}">
        `;
        tbody.appendChild(tr);
    });
    
    document.getElementById('celdaTotal').textContent = "S/. " + total.toFixed(2);
}

function eliminarItem(index) {
    items.splice(index, 1);
    renderItems();
}

// 4. CANCELAR
document.getElementById('btnCancelar').addEventListener('click', () => {
    document.getElementById('panel-pedido').classList.add('d-none');
    document.getElementById('panel-vacio').classList.remove('d-none');
    items = [];
    renderItems();
});

// 5. FILTRO DE PEDIDOS
document.querySelectorAll('input[name="filtroEstado"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const estadoFiltro = this.value || '';
        document.querySelectorAll('.pedido-card').forEach(card => {
            card.style.display = (estadoFiltro === '' || card.dataset.estado === estadoFiltro) ? '' : 'none';
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
