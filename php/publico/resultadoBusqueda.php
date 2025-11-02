<?php
$title = "Resultados de Búsqueda";
$css_file = "resultado";
$base_url = "./";

// Obtener parámetros de búsqueda
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$tipo_anuncio = isset($_GET['alquileroventa']) ? $_GET['alquileroventa'] : '';
$tipo_vivienda = isset($_GET['vivienda']) ? $_GET['vivienda'] : '';
$ciudad = isset($_GET['ciudad']) ? trim($_GET['ciudad']) : '';
$pais = isset($_GET['pais']) ? trim($_GET['pais']) : '';
$precio_max = isset($_GET['precio']) ? floatval($_GET['precio']) : 0;
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Cargar anuncios
$anuncios = include('datos/anuncios.php');
?>

<div class="resultado-main">
    <header class="resultado-header">
        <h1>Resultados de la Búsqueda</h1>
        
        <?php if(!empty($busqueda) || !empty($ciudad) || !empty($pais)): ?>
        <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
            <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Parámetros de búsqueda:</h3>
            <?php if(!empty($busqueda)): ?>
            <p><strong>Búsqueda:</strong> <?php echo htmlspecialchars($busqueda); ?></p>
            <?php endif; ?>
            <?php if(!empty($tipo_anuncio)): ?>
            <p><strong>Tipo de anuncio:</strong> <?php echo htmlspecialchars($tipo_anuncio); ?></p>
            <?php endif; ?>
            <?php if(!empty($tipo_vivienda)): ?>
            <p><strong>Tipo de vivienda:</strong> <?php echo htmlspecialchars($tipo_vivienda); ?></p>
            <?php endif; ?>
            <?php if(!empty($ciudad)): ?>
            <p><strong>Ciudad:</strong> <?php echo htmlspecialchars($ciudad); ?></p>
            <?php endif; ?>
            <?php if(!empty($pais)): ?>
            <p><strong>País:</strong> <?php echo htmlspecialchars($pais); ?></p>
            <?php endif; ?>
            <?php if($precio_max > 0): ?>
            <p><strong>Precio máximo:</strong> <?php echo number_format($precio_max, 2, ',', '.'); ?> €</p>
            <?php endif; ?>
            <?php if(!empty($fecha)): ?>
            <p><strong>Fecha:</strong> <?php echo htmlspecialchars($fecha); ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <p class="resultado-count">Se han encontrado <?php echo count($anuncios); ?> resultados.</p>
    </header>

    <section class="resultados-section">
        <?php foreach($anuncios as $anuncio): ?>
        <article class="resultado-card">
            <a href="anuncio.php?id=<?php echo $anuncio['id']; ?>" class="resultado-imagen">
                <img src="<?php echo $anuncio['foto_principal']; ?>" alt="<?php echo htmlspecialchars($anuncio['titulo']); ?>" />
            </a>
            
            <div class="resultado-contenido">
                <header class="resultado-titulo">
                    <h2><a href="anuncio.php?id=<?php echo $anuncio['id']; ?>"><?php echo htmlspecialchars($anuncio['titulo']); ?></a></h2>
                </header>
                
                <dl class="resultado-info">
                    <dt>Fecha:</dt>
                    <dd><?php echo htmlspecialchars($anuncio['fecha']); ?></dd>
                    
                    <dt>Ubicación:</dt>
                    <dd><?php echo htmlspecialchars($anuncio['ciudad']); ?>, <?php echo htmlspecialchars($anuncio['pais']); ?></dd>
                    
                    <dt>Precio:</dt>
                    <dd class="resultado-precio"><?php echo number_format($anuncio['precio'], 2, ',', '.'); ?> €</dd>
                    
                    <dt>Tipo:</dt>
                    <dd><?php echo htmlspecialchars($anuncio['tipo_vivienda']); ?></dd>
                </dl>
                
                <p class="resultado-descripcion"><?php echo substr(htmlspecialchars($anuncio['texto']), 0, 100); ?>...</p>
            </div>
        </article>
        <?php endforeach; ?>
    </section>
</div>

<?php
require_once("pie.inc.php");
?>
