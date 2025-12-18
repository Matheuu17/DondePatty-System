<?php
session_start();
require_once "../modelo/modeloUsuario.php";

$modelo = new ModeloUsuario();

// 1) Determinar la sección actual
$seccion = $_GET['seccion'] ?? 'pedidosPorCobrar';

// 2) Cobrar y liberar mesa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cobrar_pedido'])) {
    $id_pedido = (int)$_POST['id_pedido'];
    if ($id_pedido) {
        $modelo->cobrarPedidoYLiberarMesa($id_pedido);
        $_SESSION['mensaje'] = 'Pedido cobrado y mesa liberada correctamente.';
    }
    header("Location: vistaCajero.php?seccion=pedidosPorCobrar");
    exit;
}

// 3) Cargar datos según la sección
$pedidosParaCobrar = [];
$pedidosCobrados = [];
$detallesPedidos = [];

if ($seccion === 'pedidosCobrados') {
    // SECCIÓN: Pedidos Cobrados (historial)
    $pedidosCobrados = $modelo->getPedidosCobrados();
    foreach ($pedidosCobrados as $pedido) {
        $detallesPedidos[$pedido['id_pedido']] = $modelo->getDetallePedidoCajero($pedido['id_pedido']);
    }
} else {
    // SECCIÓN: Pedidos por Cobrar (por defecto)
    $pedidosParaCobrar = $modelo->getPedidosParaCobrar();
    foreach ($pedidosParaCobrar as $pedido) {
        $detallesPedidos[$pedido['id_pedido']] = $modelo->getDetallePedidoCajero($pedido['id_pedido']);
    }
}

?>
