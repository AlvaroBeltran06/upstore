<?php
session_start();
include 'conexion.php';

// 1. VALIDACIONES DE SEGURIDAD
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Verificar que el carrito no esté vacío
if (!isset($_SESSION['carrito']) || count($_SESSION['carrito']) == 0) {
    $_SESSION['alerta'] = "El carrito está vacío.";
    header("Location: home.php");
    exit();
}

// 2. PREPARAR DATOS DE LA VENTA
$usuario_id = $_SESSION['id'];
$total_venta = 0;

// Calcular total final desde el carrito
foreach ($_SESSION['carrito'] as $item) {
    $total_venta += $item['importe'];
}

// Generar Folio Único (Ej: V-20231202-183045)
$folio = "V-" . date('Ymd-His'); 

// 3. INICIAR TRANSACCIÓN (Todo o Nada)
$conn->begin_transaction();

try {
    // A. Insertar Encabezado de Venta
    $stmt_venta = $conn->prepare("INSERT INTO ventas (folio, total, usuario_id) VALUES (?, ?, ?)");
    $stmt_venta->bind_param("sdi", $folio, $total_venta, $usuario_id);
    
    if (!$stmt_venta->execute()) {
        throw new Exception("Error al crear la venta.");
    }
    
    // Obtener el ID de la venta recién creada
    $venta_id = $conn->insert_id;

    // B. Insertar Detalles y Descontar Inventario
    $stmt_detalle = $conn->prepare("INSERT INTO ventas_detalle (venta_id, producto_id, cantidad, precio_unitario, importe) VALUES (?, ?, ?, ?, ?)");
    $stmt_stock = $conn->prepare("UPDATE existencias SET cantidad = cantidad - ? WHERE producto_id = ?");

    foreach ($_SESSION['carrito'] as $item) {
        $prod_id = $item['id'];
        $cant = $item['cantidad'];
        $precio = $item['precio'];
        $importe = $item['importe'];

        // Insertar detalle
        $stmt_detalle->bind_param("iiidd", $venta_id, $prod_id, $cant, $precio, $importe);
        if (!$stmt_detalle->execute()) {
            throw new Exception("Error al agregar detalle del producto ID: " . $prod_id);
        }

        // Descontar Stock
        $stmt_stock->bind_param("ii", $cant, $prod_id);
        if (!$stmt_stock->execute()) {
            throw new Exception("Error al descontar stock del producto ID: " . $prod_id);
        }
    }

    // 4. CONFIRMAR TRANSACCIÓN
    $conn->commit();

    // 5. LIMPIEZA Y REDIRECCIÓN
    unset($_SESSION['carrito']); // Vaciar carrito
    
    // Redirigir al Ticket enviando el folio
    header("Location: ticket.php?folio=" . $folio);
    exit();

} catch (Exception $e) {
    // Si algo falló, deshacemos todos los cambios
    $conn->rollback();
    $_SESSION['alerta'] = "Error en la venta: " . $e->getMessage();
    header("Location: home.php");
    exit();
}
?>