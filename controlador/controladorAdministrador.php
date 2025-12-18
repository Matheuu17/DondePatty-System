<?php
session_start();
require_once("../modelo/modeloUsuario.php");

// Solo admin:
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit();
}

$modelo = new ModeloUsuario();
$mensaje = "";

// CREATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $nombre   = $_POST['nombre'] ?? '';
    $password = $_POST['password'] ?? '';
    $role_id  = (int)($_POST['role_id'] ?? 0);

    if ($nombre && $password && $role_id) {
        $modelo->createUser($nombre, $password, $role_id);
    }
}

// UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id       = (int)($_POST['id'] ?? 0);
    $nombre   = $_POST['nombre'] ?? '';
    $password = $_POST['password'] ?? '';
    $role_id  = (int)($_POST['role_id'] ?? 0);

    if ($id && $nombre && $password && $role_id) {
        $modelo->updateUser($id, $nombre, $password, $role_id);
    }
}

// DELETE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $modelo->deleteUser($id);  // debes crear este método en el modelo
    }
}

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    // Puedes crear un método getUserById, o reutilizar readUser
    $todos = $modelo->readUser();
    foreach ($todos as $u) {
        if ($u['id'] == $editId) {
            $id       = $u['id'];
            $nombre   = $u['nombre'];
            $password = $u['password'];
            $rol_id   = $u['role_id'];
            break;
        }
    }
}


// Evitar "undefined variable" en la vista
$id       = $id       ?? "";
$nombre   = $nombre   ?? "";
$password = $password ?? "";
$rol_id   = $rol_id   ?? "";

// LECTURA PARA LA VISTA
$usuarios = $modelo->readUser();
$seccionAdmin = $_GET['seccion'] ?? 'reportes';

$resumenHoy   = $modelo->getResumenHoy();
$platoTop     = $modelo->getPlatoMasVendido();
$clienteTop   = $modelo->getClienteTop();
$meseroTop    = $modelo->getMeseroTop();
$ventasPorDia = $modelo->getVentasPorDia();
$topPlatos    = $modelo->getTopPlatos();

?>
