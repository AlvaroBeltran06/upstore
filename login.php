<?php
session_start();
include 'conexion.php';

// Lógica PHP (Backend)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, nombre_completo, contraseña, rol FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($pass, $row['contraseña'])) { 
            $_SESSION['id'] = $row['id'];
            $_SESSION['nombre'] = $row['nombre_completo'];
            $_SESSION['rol'] = $row['rol']; 
            header("Location: home.php"); 
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login UpStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles/login.css">
</head>
<body>

    <div class="login-container">
        <img src="assets/images/logo_upstore_lateral.png" alt="Logo UpStore" class="logo-login">
        
        <h2>Bienvenido</h2>

        <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

        <form method="POST" action="">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>

            <div style="margin-top: 15px;"></div>

            <label for="password">Contraseña</label>
            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                <span class="toggle-password" onclick="mostrarPassword()">👁️</span>
            </div>

            <div class="botones-login">
                <button type="submit" class="btn-login">INICIAR SESIÓN</button>
            </div>
        </form>
    </div>

    <script>
        function mostrarPassword() {
            var inputPass = document.getElementById("password");
            if (inputPass.type === "password") {
                inputPass.type = "text";
            } else {
                inputPass.type = "password";
            }
        }
    </script>
</body>
</html>