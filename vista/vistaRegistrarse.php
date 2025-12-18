<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registrarse - Donde Patty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600&display=swap" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-sm" style="max-width: 400px; width: 100%;">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Crear cuenta</h4>
        </div>
        <div class="card-body p-4">
            <form action="../controlador/controladorRegistrarse.php" method="POST">
                <div class="mb-3">
                    <label class="form-label" for="username">Usuario</label>
                    <input type="text" id="username" name="username"
                           class="form-control" placeholder="Ingresa tu usuario" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Contraseña</label>
                    <input type="password" id="password" name="password"
                           class="form-control" placeholder="Ingresa tu contraseña" required>
                </div>
    
                <button type="submit" class="btn btn-success w-100">
                    Registrarse
                </button>
            </form>
        </div>
        <div class="card-footer text-center small">
            <a href="../index.php" class="text-decoration-none">Volver al inicio de sesión</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
