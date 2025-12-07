<?php
session_start();
include 'conexion.php';

// Seguridad
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    die("Acceso denegado.");
}

$tipo = $_GET['tipo'];
$formato = $_GET['formato'];
$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date('Y-m-d');
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date('Y-m-d');

// --- LÓGICA DE DATOS ---
$data = [];
$titulo = "";
$columnas = [];

if ($tipo == 'inventario') {
    $titulo = "REPORTE DE INVENTARIO Y VALORACIÓN";
    $sql = "SELECT p.codigo, p.nombre, p.precio_compra, p.precio as precio_venta, e.cantidad 
            FROM productos p 
            LEFT JOIN existencias e ON p.id = e.producto_id 
            WHERE p.activo = 1 ORDER BY p.nombre ASC";
    $res = $conn->query($sql);
    $columnas = ['Código', 'Producto', 'Costo Unit.', 'Precio Venta', 'Stock', 'Inversión Total'];
    while($r = $res->fetch_assoc()) {
        $stock = $r['cantidad'] ?? 0;
        $inversion = $r['precio_compra'] * $stock;
        $data[] = [$r['codigo'], $r['nombre'], $r['precio_compra'], $r['precio_venta'], $stock, $inversion];
    }

} elseif ($tipo == 'ventas') {
    $titulo = "REPORTE DE VENTAS Y GANANCIAS NETAS ($fecha_inicio al $fecha_fin)";
    $sql = "SELECT v.folio, v.fecha, p.nombre, 
                   (vd.cantidad - vd.cantidad_devuelta) as cantidad_neta, 
                   vd.precio_unitario, p.precio_compra, 
                   ((vd.cantidad - vd.cantidad_devuelta) * vd.precio_unitario) as total_venta,
                   ((vd.cantidad - vd.cantidad_devuelta) * (vd.precio_unitario - p.precio_compra)) as ganancia_real
            FROM ventas_detalle vd
            JOIN ventas v ON vd.venta_id = v.id
            JOIN productos p ON vd.producto_id = p.id
            WHERE v.fecha BETWEEN '$fecha_inicio 00:00:00' AND '$fecha_fin 23:59:59'
            HAVING cantidad_neta > 0 
            ORDER BY v.fecha DESC";
    $res = $conn->query($sql);
    $columnas = ['Fecha', 'Folio', 'Producto', 'Cant. Neta', 'Precio Venta', 'Total Neto', 'Ganancia Real'];
    while($r = $res->fetch_assoc()) {
        $data[] = [
            date('d/m/Y H:i', strtotime($r['fecha'])),
            $r['folio'], $r['nombre'], $r['cantidad_neta'], $r['precio_unitario'], $r['total_venta'], $r['ganancia_real']
        ];
    }

} elseif ($tipo == 'bajos') {
    $titulo = "ALERTA DE STOCK BAJO";
    $sql = "SELECT p.codigo, p.nombre, e.cantidad FROM productos p LEFT JOIN existencias e ON p.id = e.producto_id WHERE p.activo=1 AND e.cantidad < 5 ORDER BY e.cantidad ASC";
    $res = $conn->query($sql);
    $columnas = ['Código', 'Producto', 'Stock Actual'];
    while($r = $res->fetch_assoc()) {
        $data[] = [$r['codigo'], $r['nombre'], $r['cantidad']];
    }
}

// --- SALIDA CSV ---
if ($formato == 'csv') {
    $filename = "reporte_" . $tipo . "_" . date('Ymd') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, [$titulo]);
    fputcsv($output, ["Generado: " . date('d/m/Y H:i')]);
    fputcsv($output, []); 
    fputcsv($output, $columnas);
    foreach ($data as $row) { fputcsv($output, $row); }
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="styles/generar_reporte.css">
</head>
<body onload="window.print()">

    <div class="action-bar no-print">
        <a href="home.php" class="btn-print btn-close">Cerrar</a>
        <button onclick="window.print()" class="btn-print">🖨 Imprimir</button>
    </div>

    <div class="report-container">
        
        <div class="header">
            <h2>UPSTORE - SISTEMA DE VENTAS</h2>
            <h3><?php echo $titulo; ?></h3>
        </div>

        <div class="info">
            <span><strong>Usuario:</strong> <?php echo $_SESSION['nombre']; ?></span>
            <span><strong>Emisión:</strong> <?php echo date('d/m/Y H:i'); ?></span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <?php foreach($columnas as $col): ?>
                            <th><?php echo $col; ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $suma_total = 0;
                    $suma_ganancia = 0;
                    foreach($data as $row): 
                        if ($tipo == 'inventario') $suma_total += $row[5]; 
                        if ($tipo == 'ventas') {
                            $suma_total += $row[5]; 
                            $suma_ganancia += $row[6]; 
                        }
                    ?>
                    <tr>
                        <?php foreach($row as $index => $cell): ?>
                            <td class="<?php echo (is_numeric($cell) && $index > 1) ? 'text-right' : ''; ?>">
                                <?php 
                                    // Formato de moneda inteligente
                                    if (($tipo == 'ventas' && $index == 3) || ($tipo == 'inventario' && $index == 4)) {
                                        echo $cell; 
                                    } elseif (is_numeric($cell) && $index > 1 && $tipo != 'bajos') {
                                        echo '$' . number_format($cell, 2);
                                    } else {
                                        echo $cell;
                                    }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if ($tipo != 'bajos'): ?>
                    <tr class="total-row">
                        <td colspan="<?php echo count($columnas) - ($tipo == 'ventas' ? 2 : 1); ?>" class="text-right">TOTALES:</td>
                        <td class="text-right">$<?php echo number_format($suma_total, 2); ?></td>
                        <?php if ($tipo == 'ventas'): ?>
                            <td class="text-right">$<?php echo number_format($suma_ganancia, 2); ?></td>
                        <?php endif; ?>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>