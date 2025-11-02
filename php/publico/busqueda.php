<?php
$title = "Búsqueda de Propiedades";
$css_file = "busqueda";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
?>

<div class="busqueda-main">
    <h1 class="busqueda-titulo">Buscar Propiedades</h1>
    
    <form class="busqueda-form" action="resultado.php" method="get">
        <fieldset class="form-section">
            <legend>Tipo de propiedad</legend>
            
            <label for="alquiler">
                Tipo de anuncio
                <select name="alquileroventa" id="alquiler">
                    <option value="">-- Seleccione --</option>
                    <option value="alquiler">Alquiler</option>
                    <option value="venta">Venta</option>
                </select>
            </label>

            <label for="tipo">
                Tipo de vivienda
                <select name="vivienda" id="tipo">
                    <option value="">-- Seleccione --</option>
                    <option value="obranueva">Obra nueva</option>
                    <option value="vivienda">Vivienda</option>
                    <option value="oficina">Oficina</option>
                    <option value="local">Local</option>
                    <option value="garaje">Garaje</option>
                </select>
            </label>
        </fieldset>

        <fieldset class="form-section">
            <legend>Ubicación</legend>
            
            <label for="ciudad">
                Ciudad
                <input type="text" id="ciudad" name="ciudad" placeholder="Ej: Barcelona">
            </label>

            <label for="pais">
                País
                <input type="text" id="pais" name="pais" placeholder="Ej: España">
            </label>
        </fieldset>

        <fieldset class="form-section">
            <legend>Filtros adicionales</legend>
            
            <label for="precio">
                Precio máximo
                <input type="number" id="precio" name="precio" placeholder="Precio máximo" min="0">
            </label>

            <label for="fecha">
                Fecha
                <input type="date" id="fecha" name="fecha">
            </label>
        </fieldset>

        <menu class="busqueda-acciones">
            <li><button type="submit" class="btn-buscar">Buscar</button></li>
            <li><button type="reset" class="btn-limpiar">Limpiar</button></li>
        </menu>
    </form>
</div>

<?php
require_once("pie.inc.php");
?>
