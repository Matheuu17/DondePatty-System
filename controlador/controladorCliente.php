<?php
session_start();
require_once "../modelo/modeloUsuario.php";

$modelo = new ModeloUsuario();

// Id del cliente logueado (role_id = 6)
$id_cliente = $_SESSION['user_id'] ?? null;

// Si no hay cliente logueado, podrías redirigir al login
if (!$id_cliente) {
    header("Location: ../index.php");
    exit;
}

$seccionCliente = $_GET['seccion'] ?? 'mis_pedidos';

// Datos del cliente (opcional, para mostrar nombre en sidebar)
$clienteActual = [
    'nombre' => $_SESSION['username'] ?? 'Cliente'
];

// ----------------- ACCIONES POST -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Cliente crea un nuevo pedido
    if (($_POST['accion'] ?? '') === 'crear_pedido_cliente') {

        $items = $_POST['items'] ?? [];

        if (!empty($items)) {

            // Puedes usar una mesa especial para llevar, por ejemplo id_mesa = 1
            $id_mesa_ficticia = 1;

            $total = 0;
            foreach ($items as $it) {
                $cant   = (int)$it['cantidad'];
                $precio = (float)$it['precio'];
                $total += $cant * $precio;
            }

            // El mesero podría ser NULL o un id fijo
            $id_mesero_sistema = 1;

            // Crear pedido con id_cliente
            $id_pedido = $modelo->crearPedidoMesero(
                $id_mesa_ficticia,
                $id_mesero_sistema,
                $id_cliente,
                $total
            );

            foreach ($items as $it) {
                $id_prod = (int)$it['id_producto'];
                $cant    = (int)$it['cantidad'];
                $precio  = (float)$it['precio'];
                $nota    = $it['nota'] ?? '';
                $modelo->insertarDetallePedidoMesero($id_pedido, $id_prod, $cant, $precio, $nota);
            }

            header("Location: ../vista/vistaCliente.php?seccion=mis_pedidos");
            exit;

        } else {
            header("Location: ../vista/vistaCliente.php?seccion=nuevo_pedido&error=sin_datos");
            exit;
        }
    }
}

// ----------------- DATOS PARA LAS VISTAS -----------------

// Productos para formulario "Nuevo pedido"
$productosMenu = $modelo->getProductosActivos('');

// Pedidos del cliente (solo sus pedidos por id_cliente)
$pedidosCliente = $modelo->getPedidosCliente($id_cliente) ?? [];
$detallesPedidosCliente = [];

foreach ($pedidosCliente as $p) {
    $detallesPedidosCliente[$p['id_pedido']] =
        $modelo->getDetallePedido($p['id_pedido']);
}
// Resumen para la vista
$totalPedidos   = count($pedidosCliente);
$totalConsumido = 0;
$ultimaFecha    = null;

foreach ($pedidosCliente as $p) {
    $totalConsumido += (float)$p['total'];
    if ($ultimaFecha === null || $p['fecha_hora'] > $ultimaFecha) {
        $ultimaFecha = $p['fecha_hora'];
    }
}

$resumenCliente = [
    'total_pedidos'   => $totalPedidos,
    'total_consumido' => $totalConsumido,
    'ultima_fecha'    => $ultimaFecha,
];
