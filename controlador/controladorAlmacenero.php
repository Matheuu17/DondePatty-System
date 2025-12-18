<?php
session_start();
require_once "../modelo/modeloUsuario.php";

$modelo = new ModeloUsuario();

// Crear nuevo insumo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear_insumo') {
    $nombre       = $_POST['nombre'] ?? '';
    $unidad       = $_POST['unidad'] ?? '';
    $stock_actual = $_POST['stock_actual'] ?? 0;
    $stock_minimo = $_POST['stock_minimo'] ?? 0;

    $modelo->crearInsumo($nombre, $unidad, $stock_actual, $stock_minimo);

    header("Location: ../vista/vistaAlmacenero.php");
    exit;
}

// Actualizar stocks existentes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_insumos'])) {
    foreach ($_POST['insumos'] as $id_insumo => $datos) {
        $stock_actual = $datos['stock_actual'] ?? 0;
        $stock_minimo = $datos['stock_minimo'] ?? 0;
        $modelo->actualizarInsumo($id_insumo, $stock_actual, $stock_minimo);
    }
    header("Location: ../vista/vistaAlmacenero.php");
    exit;
}

// Cargar insumos para la vista
$insumos = $modelo->getInsumos();
