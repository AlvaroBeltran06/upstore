<?php
session_start();
include 'conexion.php';

// Validar sesión de admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email  = $_POST['email'];
    $pass   = $_POST['password']; 
    $rol    = $_POST['rol'];
    $pass_encriptada = password_hash($pass, PASSWORD_DEFAULT);
    
    // --- LÓGICA DE LA FOTO ---
    $ruta_foto = null; // Por defecto nulo

    // Verificamos si se subió una imagen
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = time() . "_" . basename($_FILES['foto']['name']); // Nombre único
        $directorio_destino = "user-photo/"; // Asegúrate de crear esta carpeta
        $ruta_destino = $directorio_destino . $nombre_archivo;

        // Intentar mover el archivo
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
            $ruta_foto = $ruta_destino;
        }
    }

    // Insertar en BD
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, email, contraseña, rol, foto) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $email, $pass_encriptada, $rol, $ruta_foto);
    
    if ($stmt->execute()) {
        echo "<script>alert('¡Usuario registrado exitosamente!'); window.location.href='home.php';</script>";
    } else {
        echo "<script>alert('Error al registrar: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Registrar Usuario - UpStore</title>
    <link rel="stylesheet" href="styles/forms.css">
</head>
<body>

<div class="form-container">
    <h2>Registrar Nuevo Empleado</h2>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <label>Nombre Completo:</label>
        <input type="text" name="nombre" required placeholder="Ej: Juan Pérez">

        <label>Correo Electrónico:</label>
        <input type="email" name="email" required placeholder="usuario@upstore.com">

        <label>Contraseña:</label>
        <input type="password" name="password" required placeholder="********">
        
        <label>Foto de Perfil:</label>
        <input type="file" name="foto" accept="image/*">
        
        <label>Asignar Rol:</label>
        <select name="rol">
            <option value="vendedor">Vendedor</option>
            <option value="admin">Administrador</option>
        </select>

        <button type="submit">Registrar Usuario</button>
        <a href="home.php" class="back-link">← Cancelar y Volver</a>
    </form>
</div>

</body>
</html>