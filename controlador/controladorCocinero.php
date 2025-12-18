<?php
session_start();
require_once("../modelo/modeloUsuario.php");

$modelo = new ModeloUsuario();

// Inicializar variables para evitar "undefined"
$id_producto = "";
$nombre = "";
$descripcion = "";
$precio = "";
$categoria = "";
$activo = "";

// Determinar sección
$seccion = $_GET['seccion'] ?? 'comandas';

/* ====== CRUD PRODUCTOS (SECCIÓN MENÚ) ====== */

// CREATE producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $nombre      = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio      = (float)($_POST['precio'] ?? 0);
    $categoria   = $_POST['categoria'] ?? '';
    $activo      = (int)($_POST['activo'] ?? 0);

    if ($nombre && $descripcion && $precio && $categoria) {
        $modelo->createProducto($nombre, $descripcion, $precio, $categoria, $activo);
    }
}

// UPDATE producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id_producto = (int)($_POST['id_producto'] ?? 0);
    $nombre      = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio      = (float)($_POST['precio'] ?? 0);
    $categoria   = $_POST['categoria'] ?? '';
    $activo      = (int)($_POST['activo'] ?? 0);

    if ($id_producto && $nombre && $descripcion && $precio && $categoria) {
        $modelo->updateProducto($id_producto, $nombre, $descripcion, $precio, $categoria, $activo);
    }
}

// DELETE producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $id_producto = (int)($_POST['id_producto'] ?? 0);
    if ($id_producto) {
        $modelo->deleteProducto($id_producto);
    }
}

// EDIT producto
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $todos  = $modelo->readProducto();
    foreach ($todos as $p) {
        if ($p['id_producto'] == $editId) {
            $id_producto = $p['id_producto'];
            $nombre      = $p['nombre'];
            $descripcion = $p['descripcion'];
            $precio      = $p['precio'];
            $categoria   = $p['categoria'];
            $activo      = $p['activo'];
            break;
        }
    }
}

/* ====== CAMBIAR ESTADO DE COMANDAS (BOTONES) ====== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado_pedido'])) {
    $id_pedido    = (int)$_POST['id_pedido'];
    $nuevo_estado = $_POST['nuevo_estado'] ?? 'pendiente_cocina';

    $modelo->actualizarEstadoPedidoCocina($id_pedido, $nuevo_estado);

    header("Location: vistaCocinero.php?seccion=comandas");
    exit;
}


// Para la vista

// Productos (para sección menú)
$productos = $modelo->readProducto();

// Comandas (para sección comandas)
$comandas = [];
$detallesComanda = [];
if ($seccion === 'comandas') {
    $comandas = $modelo->getComandasCocina();
    foreach ($comandas as $c) {
        $detallesComanda[$c['id_pedido']] = $modelo->getDetalleComanda($c['id_pedido']);
    }
}

// Insumos para mostrar al cocinero (todos)
$insumosCocina = $modelo->getInsumos();
?>