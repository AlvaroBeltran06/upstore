<?php
session_start();
include 'conexion.php';

// 1. SEGURIDAD
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 2. PROCESAR EL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $precio_compra = $_POST['precio_compra']; 
    $precio_venta = $_POST['precio_venta'];
    $descripcion = $_POST['descripcion'];
    $stock_inicial = $_POST['stock'];

    // Imagen
    $ruta_imagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = time() . "_" . basename($_FILES['imagen']['name']);
        $ruta_destino = "product-images/" . $nombre_archivo;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            $ruta_imagen = $ruta_destino;
        }
    }

    $conn->begin_transaction();

    try {
        // Verificar duplicados
        $check = $conn->prepare("SELECT id, activo FROM productos WHERE codigo = ?");
        $check->bind_param("s", $codigo);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if ($row['activo'] == 1) throw new Exception("El código ya existe.");
            
            // Reactivar producto
            $prod_id = $row['id'];
            $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio_compra=?, precio=?, imagen=?, activo=1 WHERE id=?");
            $stmt->bind_param("ssddsi", $nombre, $descripcion, $precio_compra, $precio_venta, $ruta_imagen, $prod_id);
            if (!$stmt->execute()) throw new Exception("Error al reactivar.");

            // Actualizar stock
            $conn->query("UPDATE existencias SET cantidad = $stock_inicial WHERE producto_id = $prod_id");
            $mensaje = "Producto reactivado y stock actualizado.";

        } else {
            // Crear Nuevo
            $stmt = $conn->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio_compra, precio, imagen, activo) VALUES (?, ?, ?, ?, ?, ?, 1)");
            $stmt->bind_param("sssdds", $codigo, $nombre, $descripcion, $precio_compra, $precio_venta, $ruta_imagen);
            
            if (!$stmt->execute()) throw new Exception("Error al registrar.");
            $prod_id = $conn->insert_id;

            // Stock
            $stmt_stock = $conn->prepare("INSERT INTO existencias (producto_id, cantidad) VALUES (?, ?)");
            $stmt_stock->bind_param("ii", $prod_id, $stock_inicial);
            $stmt_stock->execute();
            
            $mensaje = "Producto registrado correctamente.";
        }

        $conn->commit();
        echo "<script>alert('$mensaje'); window.location.href='home.php';</script>";

    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Nuevo Producto</title>
    <link rel="stylesheet" href="styles/forms.css">
</head>
<body>

<div class="form-container">
    <h2>Nuevo Producto</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <label>Código de Barras:</label>
        <input type="text" name="codigo" required autofocus placeholder="Escanea o escribe">

        <label>Nombre:</label>
        <input type="text" name="nombre" required placeholder="Nombre del producto">

        <div class="row">
            <div class="col">
                <label>Costo Compra ($):</label> 
                <input type="number" step="0.01" name="precio_compra" required placeholder="0.00">
            </div>
            <div class="col">
                <label>Precio Venta ($):</label>
                <input type="number" step="0.01" name="precio_venta" required placeholder="0.00">
            </div>
        </div>

        <label>Stock Inicial:</label>
        <input type="number" name="stock" required value="0">

        <label>Descripción:</label>
        <textarea name="descripcion" rows="2" placeholder="Detalles opcionales..."></textarea>

        <label>Imagen:</label>
        <input type="file" name="imagen" accept="image/*">

        <button type="submit">Guardar Producto</button>
        <a href="home.php" class="back-link">Cancelar</a>
    </form>
</div>

</body>
</html>