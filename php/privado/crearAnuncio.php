<?php
session_start();

$title = "Crear Anuncio";
$css_file = "registro";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
?>

<div class="registro-main">
    <form class="registro-form" action="#" method="post">
        <h1 class="registro-titulo">Crear Nuevo Anuncio</h1>
        
        <p style="text-align: center; color: #7f8c8d; margin-bottom: 2rem;">
            Completa todos los datos para publicar tu anuncio
        </p>
        
        <fieldset class="form-section">
            <legend>Tipo de Anuncio</legend>
            
            <label for="tipoAnuncio">
                Tipo de anuncio
                <select name="tipo_anuncio" id="tipoAnuncio" required>
                    <option value="">-- Selecciona --</option>
                    <option value="venta">Venta</option>
                    <option value="alquiler">Alquiler</option>
                </select>
            </label>

            <label for="tipoVivienda">
                Tipo de vivienda
                <select name="tipo_vivienda" id="tipoVivienda" required>
                    <option value="">-- Selecciona --</option>
                    <option value="piso">Piso</option>
                    <option value="casa">Casa</option>
                    <option value="apartamento">Apartamento</option>
                    <option value="local">Local comercial</option>
                    <option value="oficina">Oficina</option>
                    <option value="garaje">Garaje</option>
                </select>
            </label>
        </fieldset>

        <fieldset class="form-section form-section-full">
            <legend>Información Básica</legend>
            
            <label for="titulo">
                Título del anuncio
                <input type="text" id="titulo" name="titulo" required 
                       placeholder="Ej: Piso luminoso en el centro">
            </label>

            <label for="precio">
                Precio (€)
                <input type="number" id="precio" name="precio" required min="0" step="0.01"
                       placeholder="Ej: 250000">
            </label>

            <label for="descripcion" style="grid-column: 1 / -1;">
                Descripción
                <textarea id="descripcion" name="descripcion" required rows="6" 
                          style="resize: vertical; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 8px; font-family: inherit;"
                          placeholder="Describe las características principales de la propiedad..."></textarea>
            </label>
        </fieldset>

        <fieldset class="form-section">
            <legend>Ubicación</legend>
            
            <label for="ciudad">
                Ciudad
                <input type="text" id="ciudad" name="ciudad" required 
                       placeholder="Ej: Valencia">
            </label>

            <label for="pais">
                País
                <input type="text" id="pais" name="pais" required 
                       placeholder="Ej: España">
            </label>
        </fieldset>

        <fieldset class="form-section">
            <legend>Características de la Vivienda</legend>
            
            <label for="superficie">
                Superficie (m²)
                <input type="number" id="superficie" name="superficie" required min="0"
                       placeholder="Ej: 120">
            </label>

            <label for="habitaciones">
                Número de habitaciones
                <input type="number" id="habitaciones" name="habitaciones" required min="0"
                       placeholder="Ej: 3">
            </label>

            <label for="banos">
                Número de baños
                <input type="number" id="banos" name="banos" required min="0"
                       placeholder="Ej: 2">
            </label>

            <label for="planta">
                Planta
                <input type="number" id="planta" name="planta" min="0"
                       placeholder="Ej: 4">
            </label>

            <label for="anoConstructor">
                Año de construcción
                <input type="number" id="anoConstructor" name="ano_construccion" 
                       min="1900" max="2025" placeholder="Ej: 2005">
            </label>
        </fieldset>
        
        <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <p style="margin: 0; color: #856404;">
                <strong>ℹ️ Nota:</strong> Este formulario solo muestra la interfaz. La funcionalidad completa de crear anuncios 
                y almacenarlos en la base de datos se implementará en una próxima práctica.
            </p>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <button type="submit" class="btn-registro" style="width: auto; padding: 1rem 3rem;">Publicar Anuncio</button>
            <a href="misAnuncios.php" 
               style="display: inline-block; background: transparent; color: #7f8c8d; padding: 1rem 3rem; border: 2px solid #e0e0e0; border-radius: 8px; font-weight: 600; text-decoration: none;">
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php
require_once("pie.inc.php");
?>
