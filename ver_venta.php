<?php
session_start();
include 'conexion.php';

if (!isset($_GET['id']) || !isset($_SESSION['id'])) {
    header("Location: home.php");
    exit();
}

$venta_id = $_GET['id'];

// 1. Obtener Info de Venta
$sql_v = "SELECT v.*, u.nombre_completo as cajero 
          FROM ventas v 
          JOIN usuarios u ON v.usuario_id = u.id 
          WHERE v.id = $venta_id";
$venta = $conn->query($sql_v)->fetch_assoc();

// 2. Obtener Productos de esa venta
$sql_d = "SELECT vd.*, p.nombre, p.codigo 
          FROM ventas_detalle vd 
          JOIN productos p ON vd.producto_id = p.id 
          WHERE vd.venta_id = $venta_id";
$detalles = $conn->query($sql_d);

// 3. Obtener Historial de Devoluciones
$sql_historial_dev = "SELECT d.*, u.nombre_completo as responsable 
                      FROM devoluciones d 
                      JOIN usuarios u ON d.usuario_id = u.id 
                      WHERE d.venta_id = $venta_id 
                      ORDER BY d.fecha DESC";
$historial_dev = $conn->query($sql_historial_dev);

// VARIABLE CLAVE
$es_devolucion_total = ($venta['estado'] == 'DEVOLUCION');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Detalle Venta - <?php echo $venta['folio']; ?></title>
    <link rel="stylesheet" href="styles/home.css">
    <link rel="stylesheet" href="styles/ver_venta.css">
</head>
<body>

<div class="detail-card">
    <div class="flex-header">
        <a href="home.php?view=historial" style="text-decoration:none; color:#777;">← Volver al Historial</a>
        
    </div>
    
    <div class="flex-header">
        <h2>Detalle de Venta</h2>
        <div>
            <?php if($venta['estado'] == 'DEVOLUCION'): ?>
                <span class="status-badge status-bad">DEVOLUCIÓN TOTAL</span>
            <?php elseif($venta['estado'] == 'PARCIAL'): ?>
                <span class="status-badge status-warning">PARCIAL</span>
            <?php else: ?>
                <span class="status-badge status-ok">COMPLETADA</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="header-info">
        <div>
            <p style="margin:5px 0;"><strong>Folio:</strong> <?php echo $venta['folio']; ?></p>
            <p style="margin:5px 0;"><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?></p>
        </div>
        <div style="text-align:right;"> <p style="margin:5px 0;"><strong>Cajero:</strong> <?php echo $venta['cajero']; ?></p>
            <p style="margin:5px 0;"><strong>Total Venta:</strong> $<?php echo number_format($venta['total'], 2); ?></p>
        </div>
    </div>

    <?php if ($es_devolucion_total): ?>
        <div class="alert-locked">
            ⚠ Esta venta ha sido devuelta en su totalidad. No se pueden realizar más acciones.
        </div>
    <?php endif; ?>

    <form action="procesar_devolucion.php" method="POST" onsubmit="return confirm('¿Estás seguro? Esta acción regresará el stock al inventario.');">
        <input type="hidden" name="venta_id" value="<?php echo $venta['id']; ?>">

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th style="text-align:center;">Cant.</th>
                        <th style="text-align:center;">Devueltos</th>
                        <th style="width:100px; text-align:right;">Devolver</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $hay_items_disponibles = false;
                    while($d = $detalles->fetch_assoc()): 
                        $cant_original = $d['cantidad'];
                        $cant_devuelta = $d['cantidad_devuelta'] ?? 0;
                        $disponibles = $cant_original - $cant_devuelta;
                        
                        if ($es_devolucion_total) $disponibles = 0;
                        if ($disponibles > 0) $hay_items_disponibles = true;
                    ?>
                    <tr style="<?php echo ($disponibles == 0) ? 'background:#f9f9f9; color:#aaa;' : ''; ?>">
                        <td>
                            <?php echo htmlspecialchars($d['nombre']); ?>
                            <br><small style="color:#999;"><?php echo $d['codigo']; ?></small>
                        </td>
                        <td>$<?php echo number_format($d['precio_unitario'], 2); ?></td>
                        <td style="text-align:center;"><?php echo $cant_original; ?></td>
                        <td style="text-align:center; color:#e74c3c; font-weight:bold;">
                            <?php echo ($cant_devuelta > 0) ? $cant_devuelta : '-'; ?>
                        </td>
                        <td style="text-align:right;">
                            <?php if($disponibles > 0): ?>
                                <input type="number" 
                                       name="items[<?php echo $d['producto_id']; ?>]" 
                                       min="0" 
                                       max="<?php echo $disponibles; ?>" 
                                       value="0"
                                       style="width:60px; padding:5px; text-align:center; border:1px solid #ccc; border-radius:4px;">
                            <?php else: ?>
                                <span style="font-size:11px; font-weight:bold; color:green;">COMPLETO</span>
                            <?php endif; ?>
                            <input type="hidden" name="precios[<?php echo $d['producto_id']; ?>]" value="<?php echo $d['precio_unitario']; ?>">
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <hr style="margin: 20px 0;">
        
        <div class="flex-actions">
            <a href="ticket.php?folio=<?php echo $venta['folio']; ?>"  class="btn-print">
                🖨 Imprimir Copia Ticket
            </a>

            <?php if (!$es_devolucion_total && $hay_items_disponibles): ?>
                <button type="submit" class="btn-refund">↩ Procesar Devolución</button>
            <?php endif; ?>
        </div>
    </form>

    <?php if($historial_dev->num_rows > 0): ?>
        <div class="history-section">
            <div class="history-title">📜 Historial de Devoluciones Realizadas</div>
            <div class="table-responsive">
                <table style="font-size:12px;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Responsable</th>
                            <th>Monto</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($h = $historial_dev->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $h['id']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($h['fecha'])); ?></td>
                                <td><?php echo $h['responsable']; ?></td>
                                <td><strong>$<?php echo number_format($h['total_devuelto'], 2); ?></strong></td>
                                <td>
                                    <a href="ticket_devolucion.php?id=<?php echo $h['id']; ?>"  class="btn-small-print">
                                        🖨 Ticket
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

</body>
</html>