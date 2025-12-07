<?php
session_start();
include 'conexion.php';

// Seguridad
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 1. OBTENER DATOS DEL USUARIO
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
}

// 2. ACTUALIZAR DATOS
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_user = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];
    
    // Lógica Foto: Si suben una nueva, la usamos. Si no, dejamos la que estaba.
    $ruta_final = $_POST['foto_actual']; 
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = time() . "_" . basename($_FILES['foto']['name']);
        $ruta_destino = "user-photo/" . $nombre_archivo;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
            $ruta_final = $ruta_destino;
        }
    }

    // Lógica Contraseña: Si escriben una, la encriptamos. Si no, ignoramos ese campo.
    if (!empty($_POST['password'])) {
        $pass_encriptada = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE usuarios SET nombre_completo=?, email=?, rol=?, foto=?, contraseña=? WHERE id=?");
        $update->bind_param("sssssi", $nombre, $email, $rol, $ruta_final, $pass_encriptada, $id_user);
    } else {
        // Query SIN contraseña
        $update = $conn->prepare("UPDATE usuarios SET nombre_completo=?, email=?, rol=?, foto=? WHERE id=?");
        $update->bind_param("ssssi", $nombre, $email, $rol, $ruta_final, $id_user);
    }

    if ($update->execute()) {
        echo "<script>alert('Usuario actualizado'); window.location.href='home.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9f9f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 400px; border-top: 5px solid #e74c3c; }
        h2 { text-align: center; color: #333; }
        input, select { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:hover { background: #c0392b; }
        .foto-preview { text-align: center; margin-bottom: 15px; }
        .foto-preview img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd; }
        .back-link { display: block; text-align: center; margin-top: 10px; text-decoration: none; color: #777; font-size: 14px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Editar Usuario</h2>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
        <input type="hidden" name="foto_actual" value="<?php echo $usuario['foto']; ?>">

        <div class="foto-preview">
            <p>Foto Actual:</p>
            <img src="<?php echo !empty($usuario['foto']) ? $usuario['foto'] : './user-photo/default.png'; ?>" alt="Foto actual">
        </div>

        <label>Nombre Completo:</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>

        <label>Correo:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

        <label>Rol:</label>
        <select name="rol">
            <option value="vendedor" <?php if($usuario['rol']=='vendedor') echo 'selected'; ?>>Vendedor</option>
            <option value="admin" <?php if($usuario['rol']=='admin') echo 'selected'; ?>>Administrador</option>
        </select>

        <label>Cambiar Foto (Opcional):</label>
        <input type="file" name="foto" accept="image/*">

        <label>Nueva Contraseña (Dejar en blanco para no cambiar):</label>
        <input type="password" name="password" placeholder="********">

        <button type="submit">Guardar Cambios</button>
        <a href="home.php" class="back-link">Cancelar y Volver</a>
    </form>
</div>

</body>
</html>