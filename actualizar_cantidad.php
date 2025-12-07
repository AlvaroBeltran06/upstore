<?php
session_start();
include 'conexion.php';

if (isset($_GET['id']) && isset($_GET['accion'])) {
    $id = $_GET['id'];
    $accion = $_GET['accion'];

    // Verificamos si el producto existe en el carrito
    if (isset($_SESSION['carrito'][$id])) {
        
        // Consultamos el stock real en la base de datos para validar
        $sql = "SELECT cantidad FROM existencias WHERE producto_id = $id";
        $result = $conn->query($sql);
        $stock_real = 0;
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stock_real = $row['cantidad'];
        }

        // LÓGICA DE SUMAR
        if ($accion == 'sumar') {
            if ($_SESSION['carrito'][$id]['cantidad'] + 1 <= $stock_real) {
                $_SESSION['carrito'][$id]['cantidad']++;
            } else {
                $_SESSION['alerta'] = "No hay más stock disponible.";
            }
        } 
        
        // LÓGICA DE RESTAR
        if ($accion == 'restar') {
            $_SESSION['carrito'][$id]['cantidad']--;
            
            // Si llega a 0, eliminamos el producto del carrito
            if ($_SESSION['carrito'][$id]['cantidad'] <= 0) {
                unset($_SESSION['carrito'][$id]);
            }
        }

        // RECALCULAR IMPORTE (Solo si el producto sigue existiendo)
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['importe'] = $_SESSION['carrito'][$id]['cantidad'] * $_SESSION['carrito'][$id]['precio'];
        }
    }
}

// Regresar al POS
header("Location: home.php");
exit();
?>