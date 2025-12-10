<?php
session_start();
include 'conexion.php';

// valida que sea admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: home.php");
    exit();
}

// se desactiva el status del producto
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("UPDATE productos SET activo = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        header("Location: home.php?q="); 
    } else {
        echo "<script>alert('Error al eliminar: " . $conn->error . "'); window.location.href='home.php';</script>";
    }
    
    $stmt->close();
} else {
    header("Location: home.php");
}
?>