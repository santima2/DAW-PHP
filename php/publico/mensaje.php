<?php
$title = "Enviar Mensaje";
$css_file = "mensaje";
$base_url = "./";

$id_anuncio = isset($_GET['id_anuncio']) ? intval($_GET['id_anuncio']) : 0;

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Mostrar error si existe
$mensaje_error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<div class="mensaje-main">
    <div class="mensaje-container">
        <header class="mensaje-header">
            <h1 class="mensaje-titulo">Enviar mensaje al vendedor</h1>
            <p class="mensaje-subtitulo">Ponte en contacto directamente con el anunciante</p>
        </header>

        <?php if(!empty($mensaje_error)): ?>
        <div style="background: #e74c3c; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <?php echo htmlspecialchars($mensaje_error); ?>
        </div>
        <?php endif; ?>

        <form id="mensajeForm" action="respuestaMensaje.php" method="post" class="mensaje-form">
            <input type="hidden" name="id_anuncio" value="<?php echo $id_anuncio; ?>">
            
            <div class="form-group-mensaje">
                <label for="tipoMensaje">Tipo de mensaje</label>
                <select id="tipoMensaje" name="tipoMensaje" required>
                    <option value="">-- Selecciona un tipo --</option>
                    <option value="masInf">Más información</option>
                    <option value="solicitarCit">Solicitar una cita</option>
                    <option value="comunicarOf">Comunicar una oferta</option>
                </select>
            </div>

            <div class="form-group-mensaje">
                <label for="textoMensaje">Mensaje</label>
                <textarea id="textoMensaje" name="mensaje" rows="8" placeholder="Escribe tu mensaje aquí..." required></textarea>
                <small class="form-hint">Máximo 500 caracteres</small>
            </div>

            <menu class="mensaje-acciones">
                <li><button type="submit" id="btnEnviar" class="btn btn-enviar">Enviar mensaje</button></li>
                <li><a href="anuncio.php?id=<?php echo $id_anuncio; ?>" class="btn btn-cancelar">Cancelar</a></li>
            </menu>
        </form>
    </div>
</div>

<?php
require_once("pie.inc.php");
?>
