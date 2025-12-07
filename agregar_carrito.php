<?php
session_start();
include 'conexion.php';

// Verificamos si enviaron un código
if (isset($_POST['codigo'])) {
    $codigo = $conn->real_escape_string($_POST['codigo']);

    // 1. BUSCAR EL PRODUCTO Y SU STOCK
    // Unimos con la tabla existencias para saber cuántos hay
    $sql = "SELECT p.id, p.codigo, p.nombre, p.precio, e.cantidad AS stock 
            FROM productos p 
            LEFT JOIN existencias e ON p.id = e.producto_id 
            WHERE p.codigo = '$codigo' AND p.activo = 1";
    
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $producto = $result->fetch_assoc();
        $id = $producto['id'];
        $stock_disponible = $producto['stock'];

        // 2. INICIALIZAR CARRITO SI NO EXISTE
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        // 3. VERIFICAR SI YA ESTÁ EN EL CARRITO
        if (isset($_SESSION['carrito'][$id])) {
            // Si ya existe, le sumamos 1, PERO verificamos stock primero
            $cantidad_actual = $_SESSION['carrito'][$id]['cantidad'];
            
            if ($cantidad_actual + 1 <= $stock_disponible) {
                $_SESSION['carrito'][$id]['cantidad']++;
                $_SESSION['carrito'][$id]['importe'] = $_SESSION['carrito'][$id]['cantidad'] * $producto['precio'];
            } else {
                // Alerta de stock insuficiente (usamos una variable de sesión para mostrarla en home)
                $_SESSION['alerta'] = "No hay suficiente stock de este producto.";
            }
        } else {
            // 4. SI NO ESTÁ, LO AGREGAMOS (Cantidad 1)
            if ($stock_disponible >= 1) {
                $_SESSION['carrito'][$id] = [
                    'id' => $producto['id'],
                    'codigo' => $producto['codigo'],
                    'nombre' => $producto['nombre'],
                    'precio' => $producto['precio'],
                    'cantidad' => 1,
                    'importe' => $producto['precio'] // 1 * precio
                ];
            } else {
                $_SESSION['alerta'] = "Producto agotado.";
            }
        }

    } else {
        $_SESSION['alerta'] = "Producto no encontrado o inactivo.";
    }
}

// Redirigir siempre al POS (home.php)
header("Location: home.php");
exit();
?>