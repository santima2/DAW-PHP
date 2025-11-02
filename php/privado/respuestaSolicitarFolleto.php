<?php
$title = "Folleto Solicitado";
$css_file = "respuestaSolicitarFolleto";
$base_url = "./";

// Recoger datos del formulario
$nombre = isset($_POST['nombre']) ? htmlspecialchars(trim($_POST['nombre'])) : '';
$correo = isset($_POST['correo']) ? htmlspecialchars(trim($_POST['correo'])) : '';
$telefono = isset($_POST['telefono']) ? htmlspecialchars(trim($_POST['telefono'])) : '';
$calle = isset($_POST['calle']) ? htmlspecialchars(trim($_POST['calle'])) : '';
$numero = isset($_POST['numero']) ? htmlspecialchars(trim($_POST['numero'])) : '';
$piso = isset($_POST['piso']) ? htmlspecialchars(trim($_POST['piso'])) : '';
$cp = isset($_POST['cp']) ? htmlspecialchars(trim($_POST['cp'])) : '';
$localidad = isset($_POST['localidad']) ? htmlspecialchars(trim($_POST['localidad'])) : '';
$provincia = isset($_POST['provincia']) ? htmlspecialchars(trim($_POST['provincia'])) : '';
$pais = isset($_POST['pais']) ? htmlspecialchars(trim($_POST['pais'])) : '';
$colorPortada = isset($_POST['colorPortada']) ? $_POST['colorPortada'] : '#000000';
$numeroCopias = isset($_POST['numeroCopias']) ? intval($_POST['numeroCopias']) : 1;
$resolucion = isset($_POST['resolucion']) ? intval($_POST['resolucion']) : 150;
$impColor = isset($_POST['impColor']) ? true : false;
$impPrecio = isset($_POST['impPrecio']) ? true : false;
$fechaLlegada = isset($_POST['fechaLlegada']) ? $_POST['fechaLlegada'] : '';

// Datos ficticios para número de páginas y fotos
$num_paginas = 8; // Valor ficticio
$num_fotos = $num_paginas * 3; // 3 fotos por página

// Calcular coste del folleto
function calcularPrecioFolleto($num_paginas, $num_fotos, $color, $resolucion) {
    $precio = 10; // Coste de procesamiento y envío
    
    if ($num_paginas < 5) {
        $precio += $num_paginas * 2;
    } elseif ($num_paginas >= 5 && $num_paginas <= 10) {
        $precio += $num_paginas * 1.8;
    } else {
        $precio += $num_paginas * 1.6;
    }
    
    if ($color) {
        $precio += $num_fotos * 0.5;
    }
    
    if ($resolucion > 300) {
        $precio += $num_fotos * 0.2;
    }
    
    return $precio;
}

$coste_folleto = calcularPrecioFolleto($num_paginas, $num_fotos, $impColor, $resolucion);
$coste_envio = 5;
$coste_total = ($coste_folleto * $numeroCopias) + $coste_envio;

$direccion_completa = "$calle, $numero" . ($piso ? ", $piso" : "") . ", $cp, $localidad, $provincia, $pais";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
?>

<div class="respuesta-main">
    <div class="mensaje-exito">
        <span class="icono-exito">✓</span>
        <h1>Su folleto ha sido solicitado correctamente</h1>
    </div>

    <div class="resumen-container">
        <h2 class="resumen-titulo">Resumen de su pedido</h2>
        <ul class="detalles-lista">
            <li class="detalle-item">
                <span class="detalle-label">Nombre:</span>
                <span class="detalle-valor"><?php echo $nombre; ?></span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Email:</span>
                <span class="detalle-valor"><?php echo $correo; ?></span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Teléfono:</span>
                <span class="detalle-valor"><?php echo $telefono; ?></span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Dirección:</span>
                <span class="detalle-valor"><?php echo $direccion_completa; ?></span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Número de páginas:</span>
                <span class="detalle-valor"><?php echo $num_paginas; ?> (valor ficticio)</span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Número de fotos:</span>
                <span class="detalle-valor"><?php echo $num_fotos; ?> (valor ficticio)</span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Color de portada:</span>
                <span class="detalle-color">
                    <input type="color" value="<?php echo $colorPortada; ?>" disabled class="color-preview">
                    <?php echo $colorPortada; ?>
                </span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Número de copias:</span>
                <span class="detalle-valor"><?php echo $numeroCopias; ?></span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Resolución:</span>
                <span class="detalle-valor"><?php echo $resolucion; ?> dpi</span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Impresión a color:</span>
                <span class="detalle-valor"><?php echo $impColor ? 'Sí' : 'No'; ?></span>
            </li>
            <li class="detalle-item">
                <span class="detalle-label">Incluir precio:</span>
                <span class="detalle-valor"><?php echo $impPrecio ? 'Sí' : 'No'; ?></span>
            </li>
            <?php if($fechaLlegada): ?>
            <li class="detalle-item">
                <span class="detalle-label">Fecha de llegada deseada:</span>
                <span class="detalle-valor"><?php echo date('d/m/Y', strtotime($fechaLlegada)); ?></span>
            </li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="coste-container">
        <p class="coste-label">Coste unitario del folleto:</p>
        <p class="coste-total"><?php echo number_format($coste_folleto, 2, ',', '.'); ?> €</p>
        
        <p class="coste-label">Coste de envío:</p>
        <p class="coste-total"><?php echo number_format($coste_envio, 2, ',', '.'); ?> €</p>
        
        <hr style="margin: 1rem 0; border: none; border-top: 2px solid #2ecc71;">
        
        <p class="coste-label">Coste total (<?php echo $numeroCopias; ?> <?php echo $numeroCopias == 1 ? 'copia' : 'copias'; ?>):</p>
        <p class="coste-total" style="font-size: 2.2rem;"><?php echo number_format($coste_total, 2, ',', '.'); ?> €</p>
    </div>
    
    <div style="text-align: center; margin-top: 2rem;">
        <a href="index.php" style="display: inline-block; background: #2ecc71; color: white; padding: 1rem 3rem; border-radius: 8px; font-weight: 600; text-decoration: none;">Volver al inicio</a>
    </div>
</div>

<?php
require_once("pie.inc.php");
?>
