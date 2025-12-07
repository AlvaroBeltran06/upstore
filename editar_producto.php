<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: home.php");
    exit();
}

// 1. OBTENER DATOS
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT p.*, e.cantidad FROM productos p LEFT JOIN existencias e ON p.id = e.producto_id WHERE p.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $producto = $result->fetch_assoc();
    } else {
        echo "<script>alert('No encontrado'); window.location.href='home.php';</script>";
        exit();
    }
}

// 2. PROCESAR ACTUALIZACIÓN
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_prod = $_POST['id'];
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $precio_compra = $_POST['precio_compra']; // NUEVO
    $precio_venta = $_POST['precio_venta'];
    $descripcion = $_POST['descripcion'];
    $nuevo_stock = $_POST['stock']; // STOCK EDITABLE

    $ruta_final = $_POST['imagen_actual']; 
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = time() . "_" . basename($_FILES['imagen']['name']);
        $ruta_destino = "product-images/" . $nombre_archivo;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
            $ruta_final = $ruta_destino;
        }
    }

    $conn->begin_transaction();

    try {
        // A. Actualizar Producto (Incluyendo precio de compra)
        $stmt_prod = $conn->prepare("UPDATE productos SET codigo=?, nombre=?, descripcion=?, precio_compra=?, precio=?, imagen=? WHERE id=?");
        $stmt_prod->bind_param("sssddsi", $codigo, $nombre, $descripcion, $precio_compra, $precio_venta, $ruta_final, $id_prod);
        
        if (!$stmt_prod->execute()) throw new Exception($stmt_prod->error);

        // B. Actualizar Stock (Directamente)
        // Verificamos si existe registro en existencias
        $check = $conn->query("SELECT id FROM existencias WHERE producto_id = $id_prod");
        if ($check->num_rows > 0) {
            $stmt_stock = $conn->prepare("UPDATE existencias SET cantidad = ? WHERE producto_id = ?");
            $stmt_stock->bind_param("ii", $nuevo_stock, $id_prod);
        } else {
            $stmt_stock = $conn->prepare("INSERT INTO existencias (producto_id, cantidad) VALUES (?, ?)");
            $stmt_stock->bind_param("ii", $id_prod, $nuevo_stock);
        }
        $stmt_stock->execute();

        $conn->commit();
        echo "<script>alert('¡Actualizado correctamente!'); window.location.href='home.php?q=';</script>";

    } catch (Exception $e) {
        $conn->rollback();
        if ($conn->errno == 1062) {
            echo "<script>alert('Error: Código de barras duplicado.');</script>";
        } else {
            echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9f9f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 500px; border-top: 5px solid #e74c3c; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        label { font-weight: bold; font-size: 14px; color: #555; display: block; margin-top: 15px; }
        input, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 25px; }
        button:hover { background: #c0392b; }
        .foto-preview { text-align: center; }
        .foto-preview img { width: 80px; height: 80px; object-fit: contain; border: 1px solid #ddd; border-radius: 5px; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #777; }
        .row { display: flex; gap: 15px; }
        .col { flex: 1; }
        
        /* Resaltar stock editable */
        .input-stock { border: 2px solid #2ecc71 !important; background: #f0fff4; font-weight: bold; color: #27ae60; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Editar Producto</h2>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
        <input type="hidden" name="imagen_actual" value="<?php echo $producto['imagen']; ?>">

        <div class="foto-preview">
            <?php $img = !empty($producto['imagen']) ? $producto['imagen'] : './assets/images/no-image.png'; ?>
            <img src="<?php echo $img; ?>" alt="Producto">
        </div>

        <label>Código:</label>
        <input type="text" name="codigo" value="<?php echo htmlspecialchars($producto['codigo']); ?>" required>

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>

        <div class="row">
            <div class="col">
                <label>Costo Compra ($):</label>
                <input type="number" step="0.01" name="precio_compra" value="<?php echo $producto['precio_compra']; ?>" required>
            </div>
            <div class="col">
                <label>Precio Venta ($):</label>
                <input type="number" step="0.01" name="precio_venta" value="<?php echo $producto['precio']; ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label style="color:#27ae60;">Stock Total (Editable):</label>
                <input type="number" name="stock" class="input-stock" value="<?php echo $producto['cantidad'] ?? 0; ?>" required>
                <small style="color:#999; font-size:10px;">Modifica este número para ajustar el inventario.</small>
            </div>
        </div>

        <label>Descripción:</label>
        <textarea name="descripcion" rows="2"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>

        <label>Cambiar Imagen:</label>
        <input type="file" name="imagen" accept="image/*">

        <button type="submit">Guardar Cambios</button>
        <a href="home.php?q=" class="back-link">Cancelar</a>
    </form>
</div>

</body>
</html>