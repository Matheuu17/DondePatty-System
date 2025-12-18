<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Administrador - Donde Patty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<?php
require_once "../controlador/controladorAdministrador.php"; // debe definir $seccionAdmin
?>

<body class="bg-light">
<div class="d-flex min-vh-100">
    <!-- SIDEBAR -->
    <aside class="d-flex flex-column p-3 bg-dark text-white vh-100 position-sticky top-0" style="width: 250px;">
        <div class="mb-4">
            <h5 class="mb-1 text-white">Administrador</h5>
        </div>
        <nav class="nav flex-column">
            <a href="?seccion=reportes" class="nav-link <?= $seccionAdmin=='reportes' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="me-3">📊</span> Reportería
            </a>
            <a href="?seccion=usuarios" class="nav-link <?= $seccionAdmin=='usuarios' ? 'active bg-primary text-white' : 'text-white' ?> d-flex align-items-center mb-2 p-2 rounded">
                <span class="me-3">👤</span> Usuarios
            </a>
        </nav>
        <hr class="text-white mt-auto">
        <a href="../controlador/controladorCerrarSesion.php" class="btn btn-danger w-100 mt-auto">Cerrar Sesión</a>
    </aside>

    <!-- MAIN -->
    <main class="flex-grow-1 p-4">
        <?php if ($seccionAdmin === 'reportes'): ?>
            <!-- SECCIÓN REPORTERÍA -->
            <h2 class="mb-4">Reportería</h2>
                <div class="mb-3 d-flex justify-content-end">
                    <a href="../controlador/controladorExportarReportes.php" class="btn btn-outline-success btn-sm">
                        Exportar reportes a Excel (CSV)
                    </a>
                </div>


            <!-- 1. Cards de ventas de hoy -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Ventas de hoy</h6>
                            <div class="h4 mb-0">
                                S/. <?= number_format($resumenHoy['total_vendido'] ?? 0, 2) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Pedidos de hoy</h6>
                            <div class="h4 mb-0">
                                <?= (int)($resumenHoy['total_pedidos'] ?? 0) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Ticket promedio hoy</h6>
                            <div class="h4 mb-0">
                                S/. <?= number_format($resumenHoy['ticket_promedio'] ?? 0, 2) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Cards de top plato / cliente / mesero -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Plato más vendido</h6>
                            <?php if (!empty($platoTop)): ?>
                                <div class="fw-bold"><?= htmlspecialchars($platoTop['nombre'] ?? '') ?></div>
                                <small class="text-muted">
                                    Vendidos: <?= (int)($platoTop['total_vendidos'] ?? 0) ?>
                                </small>
                            <?php else: ?>
                                <small class="text-muted">Sin datos aún.</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Cliente más frecuente</h6>
                            <?php if (!empty($clienteTop)): ?>
                                <div class="fw-bold"><?= htmlspecialchars($clienteTop['nombre'] ?? '') ?></div>
                                <small class="text-muted">
                                    Pedidos: <?= (int)($clienteTop['total_pedidos'] ?? 0) ?>
                                </small>
                            <?php else: ?>
                                <small class="text-muted">Sin datos aún.</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted">Mesero con más comandas</h6>
                            <?php if (!empty($meseroTop)): ?>
                                <div class="fw-bold"><?= htmlspecialchars($meseroTop['nombre'] ?? '') ?></div>
                                <small class="text-muted">
                                    Comandas: <?= (int)($meseroTop['total_comandas'] ?? 0) ?>
                                </small>
                            <?php else: ?>
                                <small class="text-muted">Sin datos aún.</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Top 5 platos -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Top 5 platos</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($topPlatos)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Plato</th>
                                        <th class="text-end">Unidades</th>
                                        <th class="text-end">Ingresos (S/.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topPlatos as $tp): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($tp['nombre']) ?></td>
                                            <td class="text-end"><?= (int)$tp['total_vendidos'] ?></td>
                                            <td class="text-end">S/. <?= number_format($tp['total_ingresos'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Sin datos de platos aún.</p>
                    <?php endif; ?>
                </div>
            </div>
            <!-- 4. Ventas por día -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Ventas por día (últimos 7 días)</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($ventasPorDia)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th class="text-end">Total vendido (S/.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ventasPorDia as $v): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($v['fecha']) ?></td>
                                            <td class="text-end">S/. <?= number_format($v['ventas_dia'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Aún no hay ventas registradas.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Ventas por día (solo cobrados)</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($ventasPorDia)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Fecha</th>
                                        <th class="text-end">Total vendido (S/.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ventasPorDia as $v): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($v['fecha']) ?></td>
                                            <td class="text-end">S/. <?= number_format($v['ventas_dia'], 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Aún no hay ventas registradas.</p>
                    <?php endif; ?>
                </div>
            </div>

        <?php else: ?>
            <!-- SECCIÓN USUARIOS -->
            <h2 class="mb-4">Gestión de usuarios</h2>

            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <?= $id ? "Editar usuario" : "Registrar nuevo usuario" ?>
                </div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

                        <div class="mb-3">
                            <label class="form-label">Nombre de usuario</label>
                            <input required type="text" name="nombre"
                                   value="<?= htmlspecialchars($nombre) ?>"
                                   class="form-control"
                                   placeholder="Ingrese el nombre de usuario" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input required type="text" name="password"
                                   value="<?= htmlspecialchars($password) ?>"
                                   class="form-control"
                                   placeholder="Ingrese la contraseña" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rol</label>
                            <select name="role_id" class="form-select" required>
                                <option value="">Seleccione rol</option>
                                <option value="1" <?= $rol_id==1?'selected':''; ?>>Administrador</option>
                                <option value="2" <?= $rol_id==2?'selected':''; ?>>Cocinero</option>
                                <option value="3" <?= $rol_id==3?'selected':''; ?>>Cajero</option>
                                <option value="4" <?= $rol_id==4?'selected':''; ?>>Almacenero</option>
                                <option value="5" <?= $rol_id==5?'selected':''; ?>>Mesero</option>
                                <option value="6" <?= $rol_id==6?'selected':''; ?>>Cliente</option>
                            </select>
                        </div>

                        <?php if (!empty($id)): ?>
                            <button type="submit" name="update" class="btn btn-warning">Actualizar</button>
                            <a href="vistaAdministrador.php?seccion=usuarios" class="btn btn-secondary">Cancelar</a>
                        <?php else: ?>
                            <button type="submit" name="add" class="btn btn-success">Registrar</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Usuarios registrados</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>Contraseña</th>
                                    <th>Rol</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($usuarios)): ?>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($usuario['id']) ?></td>
                                        <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                                        <td><?= htmlspecialchars($usuario['password']) ?></td>
                                        <td><?= htmlspecialchars($usuario['role_id']) ?></td>
                                        <td>
                                            <a href="?seccion=usuarios&edit=<?= $usuario['id'] ?>" class="btn btn-info btn-sm">Editar</a>
                                            <form method="post" style="display:inline"
                                                  onsubmit="return confirm('¿Eliminar a <?= htmlspecialchars($usuario['nombre']) ?>?');">
                                                <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                                                <button type="submit" name="delete" class="btn btn-danger btn-sm">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No hay usuarios registrados.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
