<?php
$title = "Solicitar Folleto Publicitario";
$css_file = "solicitarFolleto";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Función para calcular precio del folleto según tarifas
function calcularPrecioFolleto($num_paginas, $num_fotos, $color, $resolucion) {
    $precio = 10; // Coste de procesamiento y envío
    
    // Coste por páginas
    if ($num_paginas < 5) {
        $precio += $num_paginas * 2;
    } elseif ($num_paginas >= 5 && $num_paginas <= 10) {
        $precio += $num_paginas * 1.8;
    } else {
        $precio += $num_paginas * 1.6;
    }
    
    // Coste por color
    if ($color) {
        $precio += $num_fotos * 0.5;
    }
    
    // Coste por resolución
    if ($resolucion > 300) {
        $precio += $num_fotos * 0.2;
    }
    
    return $precio;
}

// Generar tabla de precios con PHP
?>

<div class="folleto-main">
    <h1 style="text-align: center; margin-bottom: 2rem; color: #2c3e50;">Solicitar Folleto Publicitario</h1>
    
    <h2 style="margin-bottom: 1rem;">Tarifas del servicio</h2>
    <table class="tabla-precios">
        <thead>
            <tr>
                <th>Concepto</th>
                <th>Tarifa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Coste de procesamiento y envío</td>
                <td>10€</td>
            </tr>
            <tr>
                <td>&lt; 5 páginas</td>
                <td>2€ por pág.</td>
            </tr>
            <tr>
                <td>Entre 5 y 10 páginas</td>
                <td>1.8€ por pág.</td>
            </tr>
            <tr>
                <td>&gt; 10 páginas</td>
                <td>1.6€ por pág.</td>
            </tr>
            <tr>
                <td>Blanco y negro</td>
                <td>0€</td>
            </tr>
            <tr>
                <td>Color</td>
                <td>0.5€ por foto</td>
            </tr>
            <tr>
                <td>Resolución ≤ 300 dpi</td>
                <td>0€ por foto</td>
            </tr>
            <tr>
                <td>Resolución &gt; 300 dpi</td>
                <td>0.2€ por foto</td>
            </tr>
        </tbody>
    </table>

    <h2 style="margin: 2rem 0 1rem 0;">Tabla de costes según configuración</h2>
    <p style="text-align: center; margin-bottom: 1rem; color: #7f8c8d;">
        Esta tabla muestra el coste del folleto según el número de páginas, color de impresión y resolución de las fotos.
        <br>Se considera que cada página contiene 3 fotos.
    </p>
    <table class="tabla-precios">
        <thead>
            <tr>
                <th rowspan="2">Páginas</th>
                <th rowspan="2">Fotos</th>
                <th colspan="2">Blanco y Negro</th>
                <th colspan="2">Color</th>
            </tr>
            <tr>
                <th>150-300 dpi</th>
                <th>450-900 dpi</th>
                <th>150-300 dpi</th>
                <th>450-900 dpi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            for($paginas = 1; $paginas <= 15; $paginas++) {
                $fotos = $paginas * 3;
                $precio_bn_150 = calcularPrecioFolleto($paginas, $fotos, false, 150);
                $precio_bn_450 = calcularPrecioFolleto($paginas, $fotos, false, 450);
                $precio_color_150 = calcularPrecioFolleto($paginas, $fotos, true, 150);
                $precio_color_450 = calcularPrecioFolleto($paginas, $fotos, true, 450);
                
                echo "<tr>";
                echo "<td>{$paginas}</td>";
                echo "<td>{$fotos}</td>";
                echo "<td>" . number_format($precio_bn_150, 2, ',', '.') . " €</td>";
                echo "<td>" . number_format($precio_bn_450, 2, ',', '.') . " €</td>";
                echo "<td>" . number_format($precio_color_150, 2, ',', '.') . " €</td>";
                echo "<td>" . number_format($precio_color_450, 2, ',', '.') . " €</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <h2 class="coste-envio">Coste de envío fijo: 5€</h2>

    <form action="respuestaSolicitarFolleto.php" method="post" class="formulario-folleto">
        <fieldset class="form-fieldset">
            <legend class="fieldset-titulo">Datos Personales</legend>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="correo">Correo electrónico:</label>
            <input type="email" id="correo" name="correo" required>

            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" required>
        </fieldset>

        <fieldset class="form-fieldset">
            <legend class="fieldset-titulo">Dirección de Envío</legend>
            
            <label for="calle">Calle:</label>
            <input type="text" id="calle" name="calle" required>

            <label for="numero">Número:</label>
            <input type="text" id="numero" name="numero" required>

            <label for="piso">Piso:</label>
            <input type="text" id="piso" name="piso">

            <label for="cp">Código Postal:</label>
            <input type="text" id="cp" name="cp" required>

            <label for="localidad">Localidad:</label>
            <input type="text" id="localidad" name="localidad" required>

            <label for="provincia">Provincia:</label>
            <input type="text" id="provincia" name="provincia" required>

            <label for="pais">País:</label>
            <input type="text" id="pais" name="pais" required>
        </fieldset>

        <fieldset class="form-fieldset">
            <legend class="fieldset-titulo">Especificaciones del Folleto</legend>

            <label for="colorPortada">Color de portada:</label>
            <input type="color" id="colorPortada" name="colorPortada" value="#000000">

            <label for="numeroCopias">Número de copias:</label>
            <input type="number" id="numeroCopias" name="numeroCopias" min="1" max="99" value="1" required>

            <label for="resolucion">Resolución de fotos (150-900 DPI): <span id="resolucionValor">150</span></label>
            <input type="range" id="resolucion" name="resolucion" min="150" max="900" step="150" value="150" 
                   onchange="document.getElementById('resolucionValor').textContent = this.value">

            <label>
                <input type="checkbox" name="impColor" value="1" checked>
                Impresión a color
            </label>

            <label>
                <input type="checkbox" name="impPrecio" value="1" checked>
                Imprimir con precio
            </label>

            <label for="fechaLlegada">Fecha de llegada deseada:</label>
            <input type="date" id="fechaLlegada" name="fechaLlegada">
        </fieldset>
        
        <div class="form-acciones">
            <button type="submit" class="btn-solicitar">Solicitar Folleto</button>
            <button type="reset" class="btn-reset">Borrar formulario</button>
        </div>
    </form>
</div>

<?php
require_once("pie.inc.php");
?>
