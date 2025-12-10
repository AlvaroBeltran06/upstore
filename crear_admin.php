<?php
require 'conexion.php';

// Configuración
$nombre = "Super Admin";
$email = "admin@upstore.com";
$password_plana = "12345"; 
$rol = "admin";

// Encriptar
$pass_hash = password_hash($password_plana, PASSWORD_DEFAULT);

// Insertar
$sql = "INSERT INTO usuarios (nombre_completo, email, contraseña, rol) 
        VALUES ('$nombre', '$email', '$pass_hash', '$rol')";

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generador de Admin</title>
    <style>body { font-family: sans-serif; padding: 40px; text-align: center; }</style>
</head>
<body>

<?php
if ($conn->query($sql) === TRUE) {
    echo "<h1 style='color:green;'>¡Usuario Admin Creado!</h1>";
    echo "<p>Credenciales:</p>";
    echo "<strong>Email:</strong> $email <br>";
    echo "<strong>Pass:</strong> $password_plana <br><br>";
    echo "<a href='login.php' style='background:#333; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Ir al Login</a>";

    echo "<hr>";

    // --- LÓGICA DE AUTODESTRUCCIÓN ---
    // Intentamos borrar el archivo actual (_FILE_)
    if (unlink(__FILE__)) {
        echo "<div style='color: #155724; background-color: #d4edda; border-color: #c3e6cb; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
        echo "💣 <strong>SEGURIDAD:</strong> Este archivo se ha <strong>AUTO-DESTRUIDO</strong> exitosamente.<br>";
        echo "Ya no existe en tu carpeta. El sistema está seguro.";
        echo "</div>";
    } else {
        // Si falla (por permisos de carpeta en Windows/Linux), avisamos fuerte
        echo "<div style='color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
        echo "⚠️ <strong>ERROR DE SEGURIDAD:</strong> No pude auto-borrarme (falta de permisos).<br>";
        echo "<u>POR FAVOR, VE A LA CARPETA Y BORRA 'crear_admin.php' MANUALMENTE AHORA MISMO.</u>";
        echo "</div>";
    }

} else {
    // Si ya existe o hubo error SQL
    echo "<h2 style='color:red;'>Error</h2>";
    echo "<p>" . $conn->error . "</p>";
    echo "<p>Probablemente el usuario ya existe. Borra este archivo manualmente.</p>";
}
?>

</body>
</html>