<?php
$title = "Detalle del Anuncio";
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
        </header>

        <figure class="detalle-imagen-principal">
            <img src="<?php echo $anuncio['foto_principal']; ?>" alt="Imagen principal del anuncio">
        </figure>

        <section class="detalle-info">
            <h2>Descripción</h2>
            <p><?php echo htmlspecialchars($anuncio['texto']); ?></p>

            <dl class="detalle-datos">
                <dt>Precio:</dt>
                <dd class="precio-destacado"><?php echo number_format($anuncio['precio'], 2, ',', '.'); ?> €</dd>
                
                <dt>Fecha:</dt>
                <dd><?php echo htmlspecialchars($anuncio['fecha']); ?></dd>
                
                <dt>Ciudad:</dt>
                <dd><?php echo htmlspecialchars($anuncio['ciudad']); ?></dd>
                
                <dt>País:</dt>
                <dd><?php echo htmlspecialchars($anuncio['pais']); ?></dd>
                
                <dt>Tipo:</dt>
                <dd><?php echo htmlspecialchars($anuncio['tipo_anuncio']); ?> - <?php echo htmlspecialchars($anuncio['tipo_vivienda']); ?></dd>
                
                <dt>Usuario:</dt>
                <dd><?php echo htmlspecialchars($anuncio['usuario']); ?></dd>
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
            <a href="mensaje.php?id_anuncio=<?php echo $id_anuncio; ?>" class="btn btn-mensaje">Enviar mensaje al vendedor</a>
        </footer>
    </article>
</div>

<?php
require_once("pie.inc.php");
?>
