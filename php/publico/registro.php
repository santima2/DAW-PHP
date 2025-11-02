<?php
$title = "Registro de Usuario";
$css_file = "registro";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");

// Mostrar errores si existen
$errores = [];
if(isset($_GET['errores'])) {
    $errores = explode('|', $_GET['errores']);
}

// Recuperar datos del formulario si hay errores
$datos = [];
if(isset($_GET['datos'])) {
    parse_str($_GET['datos'], $datos);
}
?>

<div class="registro-main">
    <form class="registro-form" action="respuestaRegistro.php" method="post" enctype="multipart/form-data">
        <h1 class="registro-titulo">Crear cuenta</h1>
        
        <?php if(!empty($errores)): ?>
        <div style="background: #e74c3c; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <strong>Se encontraron los siguientes errores:</strong>
            <ul style="margin: 0.5rem 0 0 1.5rem;">
                <?php foreach($errores as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <fieldset class="form-section">
            <legend>Credenciales</legend>
            
            <label for="nomUsuario">
                Nombre de Usuario
                <input type="text" id="nomUsuario" name="nomUsuario" 
                       value="<?php echo isset($datos['nomUsuario']) ? htmlspecialchars($datos['nomUsuario']) : ''; ?>">
            </label>

            <label for="correoelectronico">
                Email
                <input type="email" id="correoelectronico" name="correoelectronico" 
                       value="<?php echo isset($datos['correoelectronico']) ? htmlspecialchars($datos['correoelectronico']) : ''; ?>">
            </label>

            <label for="contraseña">
                Contraseña
                <input type="password" id="contraseña" name="contraseña">
            </label>

            <label for="contraseña2">
                Repetir contraseña
                <input type="password" id="contraseña2" name="contraseña2">
            </label>
        </fieldset>

        <fieldset class="form-section">
            <legend>Información personal</legend>
            
            <label for="selectorgenero">
                Sexo
                <select name="genero" id="selectorgenero">
                    <option value="otro" <?php echo (isset($datos['genero']) && $datos['genero'] == 'otro') ? 'selected' : ''; ?>>Otro</option>
                    <option value="Hombre" <?php echo (isset($datos['genero']) && $datos['genero'] == 'Hombre') ? 'selected' : ''; ?>>Hombre</option>
                    <option value="Mujer" <?php echo (isset($datos['genero']) && $datos['genero'] == 'Mujer') ? 'selected' : ''; ?>>Mujer</option>
                </select>
            </label>

            <label for="fechanac">
                Fecha de Nacimiento
                <input type="date" id="fechanac" name="fechanac" 
                       value="<?php echo isset($datos['fechanac']) ? htmlspecialchars($datos['fechanac']) : ''; ?>">
            </label>
        </fieldset>

        <fieldset class="form-section">
            <legend>Ubicación</legend>
            
            <label for="ciudad">
                Ciudad
                <input type="text" id="ciudad" name="ciudad" 
                       value="<?php echo isset($datos['ciudad']) ? htmlspecialchars($datos['ciudad']) : ''; ?>">
            </label>

            <label for="pais">
                País de residencia
                <input type="text" id="pais" name="pais" 
                       value="<?php echo isset($datos['pais']) ? htmlspecialchars($datos['pais']) : ''; ?>">
            </label>
        </fieldset>

        <fieldset class="form-section form-section-full">
            <legend>Foto de perfil</legend>
            
            <label for="fotoperfilusuario">
                Seleccionar imagen
                <input type="file" id="fotoperfilusuario" name="fotoperfilusuario" accept="image/*">
            </label>
            <p style="color: #7f8c8d; font-size: 0.9rem; margin-top: 0.5rem;">
                Nota: La subida de ficheros se implementará en una próxima práctica.
            </p>
        </fieldset>
        
        <button type="submit" id="boton_registro" class="btn-registro">Registrarse</button>
    </form>
</div>

<?php
require_once("pie.inc.php");
?>
