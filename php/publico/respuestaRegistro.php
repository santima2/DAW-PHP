<?php
// Respuesta del formulario de registro
$base_url = "./";

// Recoger datos del formulario
$nomUsuario = isset($_POST['nomUsuario']) ? trim($_POST['nomUsuario']) : '';
$correo = isset($_POST['correoelectronico']) ? trim($_POST['correoelectronico']) : '';
$password = isset($_POST['contraseña']) ? $_POST['contraseña'] : '';
$password2 = isset($_POST['contraseña2']) ? $_POST['contraseña2'] : '';
$genero = isset($_POST['genero']) ? $_POST['genero'] : '';
$fechanac = isset($_POST['fechanac']) ? $_POST['fechanac'] : '';
$ciudad = isset($_POST['ciudad']) ? trim($_POST['ciudad']) : '';
$pais = isset($_POST['pais']) ? trim($_POST['pais']) : '';

// Array para almacenar errores
$errores = [];

// Validaciones requeridas por la práctica
if(empty($nomUsuario)) {
    $errores[] = "El nombre de usuario es obligatorio";
}

if(empty($password)) {
    $errores[] = "La contraseña es obligatoria";
}

if(empty($password2)) {
    $errores[] = "Debe repetir la contraseña";
}

if(!empty($password) && !empty($password2) && $password !== $password2) {
    $errores[] = "Las contraseñas no coinciden";
}

// Si hay errores, redirigir al formulario con los datos
if(!empty($errores)) {
    $errores_encoded = urlencode(implode('|', $errores));
    $datos_encoded = http_build_query($_POST);
    header("Location: registro.php?errores=$errores_encoded&datos=$datos_encoded");
    exit;
}

// Si todo está correcto, mostrar la respuesta
$title = "Registro Completado";
$css_file = "registro";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
?>

<div class="registro-main">
    <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 2rem; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
        <div style="background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); color: white; padding: 2rem; border-radius: 8px; text-align: center; margin-bottom: 2rem;">
            <span style="font-size: 3rem; display: block; margin-bottom: 1rem;">✓</span>
            <h1 style="font-size: 1.8rem; margin: 0;">¡Registro completado con éxito!</h1>
        </div>
        
        <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: #2c3e50; border-bottom: 2px solid #2ecc71; padding-bottom: 0.5rem;">Datos registrados:</h2>
        
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
            <h3 style="font-size: 1.2rem; margin-bottom: 1rem; color: #2c3e50;">Credenciales</h3>
            <p style="margin-bottom: 0.5rem;"><strong>Nombre de usuario:</strong> <?php echo htmlspecialchars($nomUsuario); ?></p>
            <p style="margin-bottom: 0.5rem;"><strong>Email:</strong> <?php echo htmlspecialchars($correo); ?></p>
            <p style="margin-bottom: 0.5rem;"><strong>Contraseña:</strong> ******** (oculta por seguridad)</p>
        </div>
        
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
            <h3 style="font-size: 1.2rem; margin-bottom: 1rem; color: #2c3e50;">Información Personal</h3>
            <?php if(!empty($genero)): ?>
            <p style="margin-bottom: 0.5rem;"><strong>Sexo:</strong> <?php echo htmlspecialchars($genero); ?></p>
            <?php endif; ?>
            <?php if(!empty($fechanac)): ?>
            <p style="margin-bottom: 0.5rem;"><strong>Fecha de nacimiento:</strong> <?php echo date('d/m/Y', strtotime($fechanac)); ?></p>
            <?php endif; ?>
        </div>
        
        <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.2rem; margin-bottom: 1rem; color: #2c3e50;">Ubicación</h3>
            <?php if(!empty($ciudad)): ?>
            <p style="margin-bottom: 0.5rem;"><strong>Ciudad:</strong> <?php echo htmlspecialchars($ciudad); ?></p>
            <?php endif; ?>
            <?php if(!empty($pais)): ?>
            <p style="margin-bottom: 0.5rem;"><strong>País:</strong> <?php echo htmlspecialchars($pais); ?></p>
            <?php endif; ?>
        </div>
        
        <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <p style="margin: 0; color: #856404;">
                <strong>Nota:</strong> La foto de perfil no se ha procesado. La subida de archivos se implementará en una próxima práctica.
            </p>
        </div>
        
        <div style="text-align: center;">
            <a href="index.php" style="display: inline-block; background: #2ecc71; color: white; padding: 1rem 3rem; border-radius: 8px; font-weight: 600; text-decoration: none; margin-right: 1rem;">Ir al inicio</a>
            <a href="controlAcceso.php" style="display: inline-block; background: transparent; color: #2ecc71; padding: 1rem 3rem; border: 2px solid #2ecc71; border-radius: 8px; font-weight: 600; text-decoration: none;">Iniciar sesión</a>
        </div>
    </div>
</div>

<?php
require_once("pie.inc.php");
?>
