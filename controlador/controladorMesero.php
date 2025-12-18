<?php
session_start();
require_once "../modelo/modeloUsuario.php";

$modelo = new ModeloUsuario();
$id_mesero = $_SESSION['user_id'] ?? 1; 

// SECCIÓN ACTUAL DEL MESERO: mesas / pedidos
$seccionMesero = $_GET['seccion'] ?? 'mesas';


// Clientes (usuarios rol 6)
$clientes = $modelo->getClientes();



// Acción: marcar pedido como "para_cobrar"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marcar_para_cobrar_mesero'])) {
    $id_pedido = (int)$_POST['id_pedido'];
    if ($id_pedido) {
        $modelo->actualizarEstadoPedido($id_pedido, 'para_cobrar');
    }
    header("Location: ../vista/vistaMesero.php?seccion=pedidos");
    exit;
}

// Cargar pedidos del mesero para la sección "Mis pedidos"

$pedidosMesero = [];
if ($seccionMesero === 'pedidos') {
    $pedidosMesero = $modelo->getPedidosMesero($id_mesero);
}

// Si es POST y viene del formulario de nuevo pedido

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear_pedido') {
    // 1. Datos básicos
    $id_mesa    = (int)($_POST['id_mesa'] ?? 0);
    $id_cliente = !empty($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : null;
    $items      = $_POST['items'] ?? [];

    if ($id_mesa && !empty($items)) {

        // 2. Insertar cabecera en pedidos
        // Si NO tienes columna id_cliente, quita esa parte del SQL.
        $total = 0;
        foreach ($items as $it) {
            $cant   = (int)$it['cantidad'];
            $precio = (float)$it['precio'];
            $total += $cant * $precio;
        }

        // Construir SQL de cabecera según tus columnas reales
        // Ejemplo: pedidos(id_pedido, id_mesa, id_mesero, estado, fecha_hora, total)
        $id_pedido = $modelo->crearPedidoMesero($id_mesa, $id_mesero, $id_cliente, $total);

        // 3. Insertar detalle para cada item
        foreach ($items as $it) {
            $id_prod  = (int)$it['id_producto'];
            $cant     = (int)$it['cantidad'];
            $precio   = (float)$it['precio'];
            $nota     = $it['nota'] ?? '';
            $modelo->insertarDetallePedidoMesero($id_pedido, $id_prod, $cant, $precio, $nota);
        }

        // 4. Opcional: marcar mesa como ocupada
        $modelo->marcarMesaOcupada($id_mesa);

        // 5. Redirigir de vuelta a la vista del mesero
        header("Location: ../vista/vistaMesero.php?seccion=mesas");
        exit;
    } else {
        // Faltan datos: sin mesa o sin items
        header("Location: ../vista/vistaMesero.php?seccion=mesas&error=sin_datos");
        exit;
    }
}

if ($seccionMesero === 'pedidos') {
    $pedidosMesero = $modelo->getPedidosMesero($id_mesero);
    
    $detallesPedidosMesero = [];
    foreach ($pedidosMesero as $pedido) {
        $detallesPedidosMesero[$pedido['id_pedido']] = $modelo->getDetallePedidoMesero($pedido['id_pedido']);
    }
}


// Si es GET, solo preparar datos para la vista
// Mesas
$mesas = $modelo->getMesas();
// Menú de productos activos
$productosMenu = $modelo->getProductosActivos('');
// Clientes (si tienes tabla clientes; si no, deja un array vacío)
// Cargar pedidos del mesero para la sección "Mis pedidos"
$pedidosMesero = [];
if ($seccionMesero === 'pedidos') {
    $pedidosMesero = $modelo->getPedidosMesero($id_mesero);
}
