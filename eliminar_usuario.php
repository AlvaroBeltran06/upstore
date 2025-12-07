<?php
session_start();
include 'conexion.php';

// Seguridad: Solo admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Evitar que el admin se elimine a sí mismo (opcional pero recomendado)
    if ($id == $_SESSION['id']) {
        echo "<script>alert('No puedes eliminar tu propia cuenta.'); window.location.href='home.php';</script>";
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: home.php"); // Redirigir al terminar
    } else {
        echo "Error al eliminar.";
    }
}
?>