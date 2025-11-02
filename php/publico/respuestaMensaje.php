<?php
$title = "Mensaje Enviado";
$css_file = "respuestaMensaje";
$base_url = "./";

// Validar que lleguen los datos
if(!isset($_POST['tipoMensaje']) || !isset($_POST['mensaje'])) {
    header("Location: index.php");
    exit;
}

$tipo_mensaje = trim($_POST['tipoMensaje']);
$texto_mensaje = trim($_POST['mensaje']);
$id_anuncio = isset($_POST['id_anuncio']) ? intval($_POST['id_anuncio']) : 0;

// Validaciones
$errores = [];

if(empty($tipo_mensaje)) {
    $errores[] = "Debe seleccionar un tipo de mensaje.";
}

if(empty($texto_mensaje)) {
    $errores[] = "El texto del mensaje no puede estar vacío.";
}

// Si hay errores, redirigir
if(!empty($errores)) {
    $mensaje_error = implode(" ", $errores);
    header("Location: mensaje.php?error=" . urlencode($mensaje_error));
    exit;
}

// Convertir el tipo de mensaje a texto legible
$tipos_mensaje = [
    'masInf' => 'Más información',
    'solicitarCit' => 'Solicitar una cita',
    'comunicarOf' => 'Comunicar una oferta'
];

$tipo_legible = isset($tipos_mensaje[$tipo_mensaje]) ? $tipos_mensaje[$tipo_mensaje] : $tipo_mensaje;

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
?>

<main style="max-width: 800px; margin: 0 auto; padding: 2rem 1rem; background: white; border: 1px solid #e0e0e0; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-top: 2rem;">
    <h1 style="font-size: 2rem; text-align: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 2px solid #2ecc71; color: #2ecc71;">Mensaje Enviado Correctamente</h1>
    
    <p style="margin-bottom: 1rem; color: #7f8c8d; line-height: 1.8;">Tu mensaje ha sido almacenado en la base de datos y será enviado al vendedor.</p>
    
    <h2 style="font-size: 1.5rem; margin-top: 2rem; margin-bottom: 1rem; color: #2c3e50;">Resumen del mensaje enviado:</h2>
    
    <p style="background: #f8f9fa; padding: 0.5rem 1rem; border-radius: 8px; border-left: 4px solid #2ecc71; margin-bottom: 0.5rem;">
        <strong style="color: #2c3e50; font-weight: 600; display: inline-block; min-width: 150px;">Tipo de mensaje:</strong> 
        <?php echo htmlspecialchars($tipo_legible); ?>
    </p>
    
    <p style="background: #f8f9fa; padding: 0.5rem 1rem; border-radius: 8px; border-left: 4px solid #2ecc71; margin-bottom: 0.5rem;">
        <strong style="color: #2c3e50; font-weight: 600; display: inline-block; min-width: 150px;">Texto del mensaje:</strong>
    </p>
    <p style="background: white; padding: 1rem; border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 1rem; margin-left: 1rem; font-style: italic;">
        <?php echo nl2br(htmlspecialchars($texto_mensaje)); ?>
    </p>
    
    <p style="background: #f8f9fa; padding: 0.5rem 1rem; border-radius: 8px; border-left: 4px solid #2ecc71; margin-bottom: 0.5rem;">
        <strong style="color: #2c3e50; font-weight: 600; display: inline-block; min-width: 150px;">Fecha de envío:</strong> 
        <?php echo date('d/m/Y H:i'); ?>
    </p>
    
    <?php if($id_anuncio > 0): ?>
    <p style="background: #f8f9fa; padding: 0.5rem 1rem; border-radius: 8px; border-left: 4px solid #2ecc71; margin-bottom: 0.5rem;">
        <strong style="color: #2c3e50; font-weight: 600; display: inline-block; min-width: 150px;">Anuncio:</strong> 
        ID #<?php echo $id_anuncio; ?>
    </p>
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 2rem;">
        <a href="index.php" style="display: inline-block; background: #2ecc71; color: white; padding: 1rem 3rem; border-radius: 8px; font-weight: 600; font-size: 1.1rem; text-decoration: none;">Volver al inicio</a>
    </div>
</main>

<?php
require_once("pie.inc.php");
?>
