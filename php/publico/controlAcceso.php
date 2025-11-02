<?php
// Página de control de acceso - No visible para el usuario
// Valida el acceso a la parte privada

$base_url = './';

// Validación de campos vacíos o solo espacios
if (!isset($_POST['usuario']) || !isset($_POST['password'])) {
    header("Location: index.php?error=campos_vacios");
    exit;
}

$usuario = trim($_POST['usuario']);
$password = trim($_POST['password']);

// Verificar que no estén vacíos después del trim
if (empty($usuario) || empty($password)) {
    header("Location: index.php?error=campos_vacios");
    exit;
}

// Cargar usuarios permitidos desde archivo
$usuarios_permitidos = include('datos/usuarios.php');

// Verificar si el usuario existe y la contraseña es correcta
$acceso_permitido = false;
foreach ($usuarios_permitidos as $user) {
    if ($user['usuario'] === $usuario && $user['password'] === $password) {
        $acceso_permitido = true;
        break;
    }
}

if ($acceso_permitido) {
    // Usuario correcto - iniciar sesión (se implementará en práctica posterior)
    // Por ahora redirigir a página de usuario registrado
    header("Location: indexVerificado.php");
    exit;
} else {
    // Usuario incorrecto - redirigir con mensaje de error
    header("Location: index.php?error=credenciales_incorrectas");
    exit;
}
?>
