<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Vista Almacenero - Donde Patty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600&display=swap" rel="stylesheet" />
</head>
<body class="bg-light">

<?php require_once "../controlador/controladorAlmacenero.php"; ?>

<div class="d-flex min-vh-100">
    <!-- SIDEBAR -->
    <aside class="d-flex flex-column p-3 bg-dark text-white vh-100 position-sticky top-0" style="width: 250px;">
        <div class="mb-4">
            <h5 class="mb-3 text-white">Almacenero</h5>
        </div>
        <nav class="nav flex-column">
            <span class="nav-link text-white-50 d-flex align-items-center mb-2 p-2">
                <span class="material-symbols-outlined me-3 fs-5">inventory_2</span> Insumos de cocina
            </span>
        </nav>
        <hr class="text-white mt-auto">
        <a href="../controlador/controladorCerrarSesion.php" class="btn btn-danger w-100 mt-auto">Cerrar Sesión</a>
    </aside>

    <!-- MAIN -->
    <main class="flex-grow-1 p-4">
        <h3 class="mb-4">Insumos de cocina</h3>

        <form method="post" action="../controlador/controladorAlmacenero.php">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>Stock de insumos</span>
                    <small class="text-white-50">Edita cantidades y guarda cambios</small>
                </div>
                <div class="card-body">
                    <?php if (!empty($insumos)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Insumo</th>
                                        <th>Unidad</th>
                                        <th class="text-end">Stock actual</th>
                                        <th class="text-end">Stock mínimo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($insumos as $i): ?>
                                        <?php
                                            $bajo = $i['stock_actual'] <= $i['stock_minimo'];
                                        ?>
                                        <tr class="<?= $bajo ? 'table-warning' : '' ?>">
                                            <td><?= htmlspecialchars($i['nombre']) ?></td>
                                            <td><?= htmlspecialchars($i['unidad']) ?></td>
                                            <td class="text-end" style="max-width:130px;">
                                                <input type="number" step="0.01"
                                                       name="insumos[<?= $i['id_insumo'] ?>][stock_actual]"
                                                       value="<?= $i['stock_actual'] ?>"
                                                       class="form-control form-control-sm text-end">
                                            </td>
                                            <td class="text-end" style="max-width:130px;">
                                                <input type="number" step="0.01"
                                                       name="insumos[<?= $i['id_insumo'] ?>][stock_minimo]"
                                                       value="<?= $i['stock_minimo'] ?>"
                                                       class="form-control form-control-sm text-end">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Aún no has registrado insumos.</p>
                    <?php endif; ?>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Los insumos marcados en amarillo están en o por debajo del stock mínimo.
                    </small>
                    <button type="submit" name="guardar_insumos" class="btn btn-success">
                        <span class="material-symbols-outlined me-2">save</span>
                        Guardar cambios
                    </button>
                </div>
            </div>
        </form>
        <!-- Formulario para registrar nuevo insumo -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Registrar nuevo insumo</h5>
    </div>
    <div class="card-body">
        <form method="post" action="../controlador/controladorAlmacenero.php" class="row g-3">
            <input type="hidden" name="accion" value="crear_insumo">

            <div class="col-md-4">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" placeholder="Ej. Tomate" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Unidad</label>
                <input type="text" name="unidad" class="form-control" placeholder="kg, lt, unid" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Stock actual</label>
                <input type="number" step="0.01" name="stock_actual" class="form-control" value="0">
            </div>
            <div class="col-md-3">
                <label class="form-label">Stock mínimo</label>
                <input type="number" step="0.01" name="stock_minimo" class="form-control" value="0">
            </div>

            <div class="col-12 text-end">
                <button type="submit" class="btn btn-success">
                    <span class="material-symbols-outlined me-2">add</span>
                    Añadir insumo
                </button>
            </div>
        </form>
    </div>
</div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
