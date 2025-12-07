<?php
session_start();
include 'conexion.php';

// Solo admin
if (!isset($_SESSION['rol'])) {
    die("Acceso denegado. Inicia sesión.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $venta_id = $_POST['venta_id'];
    $items = $_POST['items']; // Array [prod_id => cantidad]
    $precios = $_POST['precios']; // Array [prod_id => precio]
    $usuario_id = $_SESSION['id'];

    // 1. FILTRAR ITEMS (Solo los que tienen cantidad > 0)
    $items_a_devolver = [];
    $total_reembolso = 0;

    if (is_array($items)) {
        foreach ($items as $prod_id => $cantidad) {
            // Convertimos a entero para evitar errores
            $cantidad = intval($cantidad);
            
            if ($cantidad > 0) {
                $precio = floatval($precios[$prod_id]);
                $importe = $cantidad * $precio;
                
                $items_a_devolver[] = [
                    'id' => $prod_id,
                    'cant' => $cantidad,
                    'precio' => $precio,
                    'importe' => $importe
                ];
                $total_reembolso += $importe;
            }
        }
    }

    // Si no seleccionó nada, error.
    if (count($items_a_devolver) == 0) {
        echo "<script>alert('Error: No seleccionaste ninguna cantidad para devolver.'); window.history.back();</script>";
        exit();
    }

    $conn->begin_transaction();

    try {
        // 2. INSERTAR ENCABEZADO DEVOLUCIÓN
        $stmt_dev = $conn->prepare("INSERT INTO devoluciones (venta_id, usuario_id, total_devuelto) VALUES (?, ?, ?)");
        $stmt_dev->bind_param("iid", $venta_id, $usuario_id, $total_reembolso);
        $stmt_dev->execute();
        $devolucion_id = $conn->insert_id;

        // Consultas preparadas
        $stmt_det_dev = $conn->prepare("INSERT INTO devoluciones_detalle (devolucion_id, producto_id, cantidad, precio_unitario, importe) VALUES (?, ?, ?, ?, ?)");
        $stmt_stock = $conn->prepare("UPDATE existencias SET cantidad = cantidad + ? WHERE producto_id = ?");
        $stmt_venta_det = $conn->prepare("UPDATE ventas_detalle SET cantidad_devuelta = cantidad_devuelta + ? WHERE venta_id = ? AND producto_id = ?");

        // 3. PROCESAR CADA ITEM
        foreach ($items_a_devolver as $item) {
            // A. Guardar detalle de esta devolución
            $stmt_det_dev->bind_param("iiidd", $devolucion_id, $item['id'], $item['cant'], $item['precio'], $item['importe']);
            $stmt_det_dev->execute();

            // B. Regresar Stock al inventario
            $stmt_stock->bind_param("ii", $item['cant'], $item['id']);
            $stmt_stock->execute();

            // C. Actualizar la venta original (sumar a lo ya devuelto)
            $stmt_venta_det->bind_param("iii", $item['cant'], $venta_id, $item['id']);
            $stmt_venta_det->execute();
        }

        // 4. CALCULAR NUEVO ESTADO DE LA VENTA
        // Verificamos si queda algo "vivo" (cantidad original - devuelta > 0)
        $sql_check = "SELECT SUM(cantidad - cantidad_devuelta) as pendientes 
                      FROM ventas_detalle 
                      WHERE venta_id = $venta_id";
        $check_res = $conn->query($sql_check);
        $check_row = $check_res->fetch_assoc();
        
        $pendientes = $check_row['pendientes'];

        if ($pendientes <= 0) {
            $nuevo_estado = 'DEVOLUCION'; // Se devolvió TODO
        } else {
            $nuevo_estado = 'PARCIAL'; // Aún quedan items vendidos
        }
        
        $conn->query("UPDATE ventas SET estado = '$nuevo_estado' WHERE id = $venta_id");

        $conn->commit();

        // 5. REDIRIGIR AL TICKET DE ESTA DEVOLUCIÓN (Usando ID)
        header("Location: ticket_devolucion.php?id=" . $devolucion_id);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        echo "Error crítico: " . $e->getMessage();
    }
}
?>