<?php
//Iniciamos la sesión para saber cuál vamos a destruir
session_start();

//Eliminamos todas las variables de sesión (id, nombre, rol)
session_unset();

//Destruimos la sesión completamente en el servidor
session_destroy();

header("Location: login.php");
exit();
?>