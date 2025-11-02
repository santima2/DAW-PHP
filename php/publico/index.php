<?php
$title = "Inicio - Sitio de Anuncios";
$css_file = "index";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Mostrar mensaje de error si viene del login
if(isset($_GET['error'])) {
    echo '<div class="mensaje-error" style="background: #e74c3c; color: white; padding: 1rem; text-align: center; margin: 1rem;">';
    if($_GET['error'] == 'campos_vacios') {
        echo 'Por favor, complete ambos campos antes de iniciar sesión.';
    } elseif($_GET['error'] == 'credenciales_incorrectas') {
        echo 'Usuario o contraseña incorrectos. Por favor, inténtelo de nuevo.';
    }
    echo '</div>';
}
?>

<section class="anuncios-section">
    <article class="busqueda">
        <form action="resultado.php" method="get">
            <input id="busquedaInput" name="busqueda" type="search" placeholder="Buscar anuncios..." aria-label="Buscar">
            <button type="submit" class="btn btn-search">Buscar</button>
        </form>
    </article>
    
    <div class="anuncios-index">
        <?php
        // Cargar anuncios ficticios
        $anuncios_disponibles = include('datos/anuncios.php');
        
        // Mostrar últimos 5 anuncios
        for($i = 0; $i < 5; $i++): 
            // Alternar entre los dos anuncios disponibles
            $anuncio = $anuncios_disponibles[$i % 2];
        ?>
        <article class="anuncio">
            <a href="anuncio.php?id=<?php echo $anuncio['id']; ?>" class="anuncio-link">
                <h2><?php echo htmlspecialchars($anuncio['titulo']); ?></h2>
            </a>
            <p class="anuncio-info">
                <span>Fecha: <?php echo htmlspecialchars($anuncio['fecha']); ?></span>
                <span>Ciudad: <?php echo htmlspecialchars($anuncio['ciudad']); ?></span>
                <span>País: <?php echo htmlspecialchars($anuncio['pais']); ?></span>
                <span class="precio">Precio: <?php echo number_format($anuncio['precio'], 2, ',', '.'); ?> €</span>
            </p>
            <a href="anuncio.php?id=<?php echo $anuncio['id']; ?>" class="anuncio-img">
                <img src="<?php echo $anuncio['foto_principal']; ?>" alt="Foto <?php echo htmlspecialchars($anuncio['titulo']); ?>">
            </a>
        </article>
        <?php endfor; ?>
    </div>
</section>

<?php
require_once("pie.inc.php");
?>
