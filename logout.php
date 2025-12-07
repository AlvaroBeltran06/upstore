<?php
// 1. Iniciamos la sesión para saber cuál vamos a destruir
session_start();

// 2. Eliminamos todas las variables de sesión (id, nombre, rol)
session_unset();

// 3. Destruimos la sesión completamente en el servidor
session_destroy();

// 4. Redirigimos al usuario al login
header("Location: login.php");
exit();
?>