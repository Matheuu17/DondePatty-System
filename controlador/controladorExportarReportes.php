<?php
session_start();
require_once "../modelo/modeloUsuario.php";

// Solo admin
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit();
}

$modelo = new ModeloUsuario();

// Datos de reportería
$resumenHoy   = $modelo->getResumenHoy();
$ventasPorDia = $modelo->getVentasPorDia();
$topPlatos    = $modelo->getTopPlatos();

// Cabeceras para descargar como CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reportes_dondepatty.csv');

$output = fopen('php://output', 'w');

// 1) Resumen de ventas de hoy
fputcsv($output, ['Resumen de ventas de hoy'], ';');
fputcsv($output, ['Total vendido', 'Total pedidos', 'Ticket promedio'], ';');
fputcsv($output, [
    $resumenHoy['total_vendido']   ?? 0,
    $resumenHoy['total_pedidos']   ?? 0,
    $resumenHoy['ticket_promedio'] ?? 0,
], ';');
fputcsv($output, [], ';'); // línea en blanco

// 2) Ventas por día
fputcsv($output, ['Ventas por dia (ultimos 7 dias)'], ';');
fputcsv($output, ['Fecha', 'Total vendido'], ';');
foreach ($ventasPorDia as $v) {
    fputcsv($output, [$v['fecha'], $v['ventas_dia']], ';');
}
fputcsv($output, [], ';');

// 3) Top 5 platos
fputcsv($output, ['Top 5 platos'], ';');
fputcsv($output, ['Plato', 'Unidades', 'Ingresos'], ';');
foreach ($topPlatos as $tp) {
    fputcsv($output, [
        $tp['nombre'],
        $tp['total_vendidos'],
        $tp['total_ingresos'],
    ], ';');
}

fclose($output);
exit;
