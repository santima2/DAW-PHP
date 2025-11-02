<?php
// Página principal para usuarios registrados
session_start();

$title = "Inicio - Sitio de Anuncios";
$css_file = "index";
$base_url = "./";

// Simulamos usuario logueado (en próxima práctica se verificará sesión real)
$_SESSION['usuario'] = isset($_GET['usuario']) ? $_GET['usuario'] : 'usuario1';

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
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
