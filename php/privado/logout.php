<?php
// Cerrar sesión
session_start();
session_destroy();

// Redirigir al inicio
header("Location: index.php");
exit;
?>
