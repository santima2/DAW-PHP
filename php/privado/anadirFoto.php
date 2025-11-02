<?php
session_start();

$title = "Añadir Foto a Anuncio";
$css_file = "registro";
$base_url = "./";

// Si viene desde verAnuncio o misAnuncios, el anuncio está preseleccionado
$id_anuncio_preseleccionado = isset($_GET['id']) ? intval($_GET['id']) : 0;
$desde_anuncio = $id_anuncio_preseleccionado > 0;

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Cargar anuncios del usuario para el select
$anuncios = include('datos/anuncios.php');
?>

<div class="registro-main">
    <form class="registro-form" action="#" method="post" enctype="multipart/form-data">
        <h1 class="registro-titulo">Añadir Foto a Anuncio</h1>
        
        <p style="text-align: center; color: #7f8c8d; margin-bottom: 2rem;">
            Completa los datos para añadir una nueva foto a tu anuncio
        </p>
        
        <fieldset class="form-section form-section-full">
            <legend>Seleccionar Anuncio</legend>
            
            <label for="anuncioSelect">
                Anuncio al que añadir la foto
                <select name="id_anuncio" id="anuncioSelect" required <?php echo $desde_anuncio ? 'disabled' : ''; ?>>
                    <?php if(!$desde_anuncio): ?>
                    <option value="">-- Selecciona un anuncio --</option>
                    <?php endif; ?>
                    
                    <?php foreach($anuncios as $anuncio): ?>
                    <option value="<?php echo $anuncio['id']; ?>" 
                            <?php echo ($desde_anuncio && $anuncio['id'] == $id_anuncio_preseleccionado) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($anuncio['titulo']); ?> - <?php echo htmlspecialchars($anuncio['ciudad']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </label>
            
            <?php if($desde_anuncio): ?>
            <input type="hidden" name="id_anuncio" value="<?php echo $id_anuncio_preseleccionado; ?>">
            <p style="color: #7f8c8d; font-size: 0.9rem; margin-top: 0.5rem;">
                El anuncio está preseleccionado y no se puede cambiar.
            </p>
            <?php endif; ?>
        </fieldset>

        <fieldset class="form-section form-section-full">
            <legend>Datos de la Foto</legend>
            
            <label for="fotoArchivo">
                Seleccionar imagen
                <input type="file" id="fotoArchivo" name="foto" accept="image/*" required>
            </label>
            
            <p style="color: #e74c3c; font-size: 0.9rem; margin-top: 0.5rem; background: #fee; padding: 0.75rem; border-radius: 5px; border-left: 3px solid #e74c3c;">
                ⚠️ <strong>Nota importante:</strong> La subida de ficheros se implementará en una próxima práctica. Por ahora, este formulario solo muestra la interfaz.
            </p>
        </fieldset>

        <fieldset class="form-section">
            <legend>Información de la Imagen</legend>
            
            <label for="textoAlternativo">
                Texto alternativo (obligatorio, mínimo 10 caracteres)
                <input type="text" id="textoAlternativo" name="texto_alt" required minlength="10" 
                       placeholder="Descripción de la imagen para accesibilidad">
            </label>

            <label for="tituloFoto">
                Título de la foto
                <input type="text" id="tituloFoto" name="titulo" 
                       placeholder="Ej: Vista del salón principal">
            </label>
        </fieldset>
        
        <div style="background: #d4edda; border: 1px solid #c3e6cb; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <p style="margin: 0; color: #155724;">
                <strong>ℹ️ Sobre el texto alternativo:</strong><br>
                El texto alternativo es obligatorio para todas las imágenes y debe tener un mínimo de 10 caracteres. 
                Este texto ayuda a las personas con discapacidad visual a entender el contenido de la imagen.
            </p>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <button type="submit" class="btn-registro" style="width: auto; padding: 1rem 3rem;">Añadir Foto</button>
            <a href="<?php echo $desde_anuncio ? 'verAnuncio.php?id='.$id_anuncio_preseleccionado : 'misAnuncios.php'; ?>" 
               style="display: inline-block; background: transparent; color: #7f8c8d; padding: 1rem 3rem; border: 2px solid #e0e0e0; border-radius: 8px; font-weight: 600; text-decoration: none;">
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php
require_once("pie.inc.php");
?>
