<?php
session_start();

$title = "Ver Anuncio";
$css_file = "anuncio";
$base_url = "./";

// Obtener ID del anuncio
$id_anuncio = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Cargar datos de anuncios
$anuncios = include('datos/anuncios.php');

// Seleccionar anuncio según ID par o impar
$anuncio = ($id_anuncio % 2 == 0) ? $anuncios[0] : $anuncios[1];

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
?>

<div class="detalle-main">
    <article class="detalle-anuncio">
        <header class="detalle-header">
            <h1><?php echo htmlspecialchars($anuncio['titulo']); ?></h1>
            <div style="text-align: right; margin-bottom: 1rem;">
                <a href="añadirFoto.php?id=<?php echo $id_anuncio; ?>" style="background: #2ecc71; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-block;">+ Añadir foto a este anuncio</a>
            </div>
        </header>

        <figure class="detalle-imagen-principal">
            <img src="<?php echo $anuncio['foto_principal']; ?>" alt="Imagen principal del anuncio">
        </figure>

        <section class="detalle-info">
            <h2>Descripción</h2>
            <p><?php echo htmlspecialchars($anuncio['texto']); ?></p>

            <dl class="detalle-datos">
                <dt>Tipo de anuncio:</dt>
                <dd><?php echo htmlspecialchars($anuncio['tipo_anuncio']); ?></dd>
                
                <dt>Tipo de vivienda:</dt>
                <dd><?php echo htmlspecialchars($anuncio['tipo_vivienda']); ?></dd>
                
                <dt>Precio:</dt>
                <dd class="precio-destacado"><?php echo number_format($anuncio['precio'], 2, ',', '.'); ?> €</dd>
                
                <dt>Fecha:</dt>
                <dd><?php echo htmlspecialchars($anuncio['fecha']); ?></dd>
                
                <dt>Ciudad:</dt>
                <dd><?php echo htmlspecialchars($anuncio['ciudad']); ?></dd>
                
                <dt>País:</dt>
                <dd><?php echo htmlspecialchars($anuncio['pais']); ?></dd>
            </dl>

            <h3>Características</h3>
            <dl class="caracteristicas">
                <dt>Superficie:</dt>
                <dd><?php echo $anuncio['caracteristicas']['superficie']; ?> m²</dd>
                
                <dt>Habitaciones:</dt>
                <dd><?php echo $anuncio['caracteristicas']['habitaciones']; ?></dd>
                
                <dt>Baños:</dt>
                <dd><?php echo $anuncio['caracteristicas']['banos']; ?></dd>
                
                <dt>Planta:</dt>
                <dd><?php echo $anuncio['caracteristicas']['planta']; ?></dd>
                
                <dt>Año de construcción:</dt>
                <dd><?php echo $anuncio['caracteristicas']['ano_construccion']; ?></dd>
            </dl>
        </section>

        <section class="detalle-galeria">
            <h3>Galería de fotos</h3>
            <ul class="galeria-grid">
                <?php foreach($anuncio['fotos'] as $foto): ?>
                <li>
                    <figure>
                        <img src="<?php echo $foto['url']; ?>" alt="<?php echo htmlspecialchars($foto['titulo']); ?>">
                        <figcaption><?php echo htmlspecialchars($foto['titulo']); ?></figcaption>
                    </figure>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <footer class="detalle-acciones">
            <a href="misAnuncios.php" style="background: #95a5a6; color: white; padding: 1rem 3rem; border-radius: 8px; font-weight: 600; font-size: 1.1rem; text-decoration: none; display: inline-block;">Volver a mis anuncios</a>
        </footer>
    </article>
</div>

<?php
require_once("pie.inc.php");
?>
