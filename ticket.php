<?php
session_start();
include 'conexion.php';

if (!isset($_GET['folio'])) {
    die("No se especificó un folio.");
}

$folio = $conn->real_escape_string($_GET['folio']);

// CONSULTAR DATOS
$sql_venta = "SELECT v.*, u.nombre_completo as cajero 
              FROM ventas v 
              JOIN usuarios u ON v.usuario_id = u.id 
              WHERE v.folio = '$folio'";
$res_venta = $conn->query($sql_venta);

if ($res_venta->num_rows == 0) {
    die("Venta no encontrada.");
}

$venta = $res_venta->fetch_assoc();

$sql_detalles = "SELECT vd.*, p.nombre 
                 FROM ventas_detalle vd 
                 JOIN productos p ON vd.producto_id = p.id 
                 WHERE vd.venta_id = " . $venta['id'];
$res_detalles = $conn->query($sql_detalles);

$total = $venta['total'];
$subtotal = $total / 1.16;
$iva = $total - $subtotal;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?php echo $folio; ?></title>
    
    <script src="./assets/js/JsBarcode.all.min.js"></script>

    <style>
        @media print {
            @page {
                size: 80mm 2000mm; 
                margin: 0;
            }
            html, body {
                width: 80mm;
                min-height: 100mm; 
                margin: 0 !important;
                padding: 0 !important;
            }
            .no-print { display: none !important; }
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background-color: #fff;
            margin: 0;
        }

        .ticket-container {
            width: 72mm; 
            margin: 0 auto; 
            padding: 5px 0;
            page-break-inside: avoid;
        }

        .ticket-header, .ticket-footer {
            text-align: center;
        }
        
        .ticket-header img {
            max-width: 150px;
            height: auto;
            filter: grayscale(100%) contrast(120%); 
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            text-align: left;
            vertical-align: top;
            padding: 2px 0;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Estilo para el código de barras */
        #barcode {
            width: 100%;
            height: auto;
            margin: 5px 0;
        }

        .btn-accion {
            display: block;
            width: 90%;
            padding: 10px;
            margin: 20px auto;
            text-align: center;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            font-family: sans-serif;
            font-weight: bold;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="ticket-container">

        <div class="ticket-header">
            <?php if(file_exists('./assets/images/logo_upstore_lateral.png')): ?>
                <img src="./assets/images/logo_upstore_lateral.png" alt="Logo">
            <?php else: ?>
                <h2 style="margin:0;">UPSTORE POS</h2>
            <?php endif; ?>
            
            <p style="margin: 5px 0;">
                RFC: XAXX010101000<br>
                Av. Principal #123, Mazatlán, Sin.<br>
                Tel: (669) 987-6543
            </p>
        </div>

        <div class="divider"></div>

        <p style="margin: 5px 0;">
            <strong>Folio:</strong> <?php echo $venta['folio']; ?><br>
            <strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?><br>
            <strong>Cajero:</strong> <?php echo strtoupper($venta['cajero']); ?>
        </p>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th style="width: 15%">Cant</th>
                    <th style="width: 55%">Desc</th>
                    <th style="width: 30%" class="text-right">Importe</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = $res_detalles->fetch_assoc()): ?>
                <tr>
                    <td style="text-align:center;"><?php echo $item['cantidad']; ?></td>
                    <td><?php echo strtoupper(substr($item['nombre'], 0, 18)); ?></td>
                    <td class="text-right">$<?php echo number_format($item['importe'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="divider"></div>

        <table style="font-weight: bold;">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">$<?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <tr>
                <td>IVA (16%):</td>
                <td class="text-right">$<?php echo number_format($iva, 2); ?></td>
            </tr>
            <tr>
                <td style="font-size: 14px; padding-top: 5px;">TOTAL:</td>
                <td class="text-right" style="font-size: 14px; padding-top: 5px;">$<?php echo number_format($total, 2); ?></td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="text-center">
            <svg id="barcode"></svg>
        </div>

        <div class="ticket-footer">
            <p>¡Gracias por su compra!</p>
            <small>Precios con IVA incluido.<br>Conserve este ticket.</small>
            <br><br>.
        </div>

    </div>

    <div class="no-print">
        <a href="home.php" class="btn-accion">Volver a Ventas</a>
    </div>

    <script>
        // Generar código de barras usando el folio de PHP
        JsBarcode("#barcode", "<?php echo $folio; ?>", {
            format: "CODE128", 
            lineColor: "#000",
            width: 1.5,        
            height: 40,        
            displayValue: true,
            fontSize: 12       
        });

        // Imprimir automáticamente después de que cargue
        window.onload = function() {
            window.print();
        }
    </script>

</body>
</html>