<?php
session_start();
include 'conexion.php';

// 1. SEGURIDAD: Solo admin puede eliminar (dar de baja)
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: home.php");
    exit();
}

// 2. PROCESAR BAJA LÓGICA
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // CAMBIO IMPORTANTE:
    // No usamos DELETE. Usamos UPDATE para desactivarlo (activo = 0).
    // Esto evita el error de llave foránea y mantiene el historial de ventas.
    $stmt = $conn->prepare("UPDATE productos SET activo = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirigir de vuelta a home (inventario)
        header("Location: home.php?q="); 
    } else {
        echo "<script>alert('Error al eliminar: " . $conn->error . "'); window.location.href='home.php';</script>";
    }
    
    $stmt->close();
} else {
    header("Location: home.php");
}
?>