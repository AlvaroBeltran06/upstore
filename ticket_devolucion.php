<?php
session_start();
include 'conexion.php';

$dev_id = null;

if (isset($_GET['id'])) {
    $dev_id = $_GET['id'];
    $sql = "SELECT d.*, v.folio as folio_venta, u.nombre_completo as autorizo 
            FROM devoluciones d 
            JOIN ventas v ON d.venta_id = v.id 
            JOIN usuarios u ON d.usuario_id = u.id 
            WHERE d.id = $dev_id";

} elseif (isset($_GET['folio'])) {
    $folio = $conn->real_escape_string($_GET['folio']);
    $sql = "SELECT d.*, v.folio as folio_venta, u.nombre_completo as autorizo 
            FROM devoluciones d 
            JOIN ventas v ON d.venta_id = v.id 
            JOIN usuarios u ON d.usuario_id = u.id 
            WHERE v.folio = '$folio' 
            ORDER BY d.id DESC LIMIT 1";
} else {
    die("Error: No se especificó devolución.");
}

$res = $conn->query($sql);
if ($res->num_rows == 0) die("Devolución no encontrada.");
$encabezado = $res->fetch_assoc();
$dev_id = $encabezado['id']; 

$sql_det = "SELECT dd.*, p.nombre 
            FROM devoluciones_detalle dd 
            JOIN productos p ON dd.producto_id = p.id 
            WHERE dd.devolucion_id = $dev_id";
$productos = $conn->query($sql_det);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Devolución #<?php echo $dev_id; ?></title>
    <style>
        @media print { 
            @page { size: 80mm 2000mm; margin: 0; } 
            html, body { width: 80mm; min-height:100mm; margin: 0 !important; padding: 0 !important;} 
            .no-print { display:none; } 
        }
        body { font-family: 'Courier New', monospace; font-size: 12px; color:#000; margin: 0; background: #fff; }
        .ticket-container { width: 72mm; margin: 0 auto; padding: 5px 0; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        .btn-accion { display: block; background: #333; color: white; padding: 10px; text-align: center; text-decoration: none; margin: 20px auto; width: 90%; border-radius: 5px; }
    </style>
</head>
<body onload="window.print()">

    <div class="ticket-container">
        <div class="text-center">
            <h2 style="margin:0;">UPSTORE</h2>
            <div style="border:1px solid #000; padding:5px; margin:10px 0; font-weight:bold;">
                *** DEVOLUCIÓN ***<br>
                REEMBOLSO CLIENTE
            </div>
        </div>

        <p>
            <strong>Folio Venta:</strong> <?php echo $encabezado['folio_venta']; ?><br>
            <strong>ID Dev:</strong> #<?php echo $encabezado['id']; ?><br>
            <strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($encabezado['fecha'])); ?><br>
            <strong>Autorizó:</strong> <?php echo strtoupper($encabezado['autorizo']); ?>
        </p>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th style="width:15%">Cant</th>
                    <th style="width:55%">Prod</th>
                    <th style="width:30%" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = $productos->fetch_assoc()): ?>
                <tr>
                    <td style="text-align:center;">-<?php echo $p['cantidad']; ?></td>
                    <td><?php echo strtoupper(substr($p['nombre'], 0, 15)); ?></td>
                    <td class="text-right">-$<?php echo number_format($p['importe'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="divider"></div>

        <div style="font-size:14px; font-weight:bold; text-align:right;">
            TOTAL REEMBOLSADO:<br>
            -$<?php echo number_format($encabezado['total_devuelto'], 2); ?>
        </div>

        <br><br><br>
        <div class="text-center">
            __________________________<br>
            Firma de Conformidad
        </div>
        <br>.
    </div>

    <div class="no-print">
        <a href="home.php" class="btn-accion">Cerrar Ventana</a>
    </div>

</body>
</html>