<?php
session_start();

$title = "Mis Anuncios";
$css_file = "resultado";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Cargar anuncios del usuario
$anuncios = include('datos/anuncios.php');
?>

<div class="resultado-main">
    <header class="resultado-header">
        <h1>Mis Anuncios</h1>
        <p class="resultado-count">Tienes <?php echo count($anuncios); ?> anuncios publicados.</p>
        <div style="text-align: center; margin-top: 1rem;">
            <a href="crearAnuncio.php" style="display: inline-block; background: #2ecc71; color: white; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; text-decoration: none;">+ Crear nuevo anuncio</a>
        </div>
    </header>

    <section class="resultados-section">
        <?php foreach($anuncios as $anuncio): ?>
        <article class="resultado-card">
            <a href="verAnuncio.php?id=<?php echo $anuncio['id']; ?>" class="resultado-imagen">
                <img src="<?php echo $anuncio['foto_principal']; ?>" alt="<?php echo htmlspecialchars($anuncio['titulo']); ?>" />
            </a>
            
            <div class="resultado-contenido">
                <header class="resultado-titulo">
                    <h2><a href="verAnuncio.php?id=<?php echo $anuncio['id']; ?>"><?php echo htmlspecialchars($anuncio['titulo']); ?></a></h2>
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
                
                <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                    <a href="verAnuncio.php?id=<?php echo $anuncio['id']; ?>" style="background: #3498db; color: white; padding: 0.5rem 1rem; border-radius: 5px; text-decoration: none; font-size: 0.9rem;">Ver/Editar</a>
                    <a href="añadirFoto.php?id=<?php echo $anuncio['id']; ?>" style="background: #2ecc71; color: white; padding: 0.5rem 1rem; border-radius: 5px; text-decoration: none; font-size: 0.9rem;">Añadir foto</a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </section>
</div>

<?php
require_once("pie.inc.php");
?>
