<?php
session_start();

$title = "Mi Cuenta";
$css_file = "usuarioRegistrado";
$base_url = "./";

require_once("cabecera.inc.php");
require_once("inicio.inc.php");
?>

<div class="usuario-main">
    <h1 class="usuario-titulo">Menú de Usuario Registrado</h1>

    <section class="seccion-usuario">
        <h2 class="seccion-titulo">Gestión de Cuenta</h2>
        <ul class="lista-opciones">
            <li class="opcion-item">
                <form class="form-inline" action="#" method="post">
                    <label for="nombre">Cambiar nombre de usuario</label>
                    <input type="text" name="nuevo_nombre" required>
                    <button class="btn-cambiar">Cambiar</button>
                </form>
            </li>
            <li class="opcion-item">
                <form class="form-inline" action="#" method="post">
                    <label for="password">Cambiar Contraseña</label>
                    <input type="password" name="nueva_password" required>
                    <button class="btn-cambiar">Cambiar</button>
                </form>
            </li>
            <li class="opcion-item">
                <form class="form-inline" action="#" method="post">
                    <label for="email">Cambiar email</label>
                    <input type="email" name="nuevo_email" required>
                    <button class="btn-cambiar">Cambiar</button>
                </form>
            </li>
            <li class="opcion-item">
                <form class="form-inline" action="#" method="post">
                    <label for="sexo">Cambiar Sexo</label>
                    <select name="nuevo_sexo" id="selectorgenero">
                        <option value="otro">Otro</option>
                        <option value="Hombre">Hombre</option>
                        <option value="Mujer">Mujer</option>
                    </select>
                    <button class="btn-cambiar">Cambiar</button>
                </form>
            </li>
            <li class="opcion-item">
                <form class="form-inline" action="#" method="post">
                    <label for="fechanac">Cambiar Fecha Nacimiento</label>
                    <input type="date" name="nueva_fecha" required>
                    <button class="btn-cambiar">Cambiar</button>
                </form>
            </li>
            <li class="opcion-item">
                <form class="form-inline" action="#" method="post">
                    <label for="ciudad">Cambiar Ciudad</label>
                    <input type="text" name="nueva_ciudad" required>
                    <label for="pais">País</label>
                    <input type="text" name="nuevo_pais" required>
                    <button class="btn-cambiar">Cambiar</button>
                </form>
            </li>
            <li class="opcion-item">
                <form class="form-inline" action="#" method="post" enctype="multipart/form-data">
                    <label for="fotoperfil">Cambiar Foto de Perfil</label>
                    <input type="file" name="nueva_foto" accept="image/*">
                    <button class="btn-cambiar">Cambiar</button>
                </form>
            </li>
            <li class="opcion-item">
                <a href="#" class="link-opcion link-danger" 
                   onclick="return confirm('¿Estás seguro de que quieres darte de baja? Esta acción no se puede deshacer.');">
                    Darse de baja
                </a>
            </li>
        </ul>
    </section>

    <section class="seccion-usuario">
        <h2 class="seccion-titulo">Gestión de Anuncios</h2>
        <ul class="lista-opciones">
            <li class="opcion-item">
                <a href="misAnuncios.php" class="link-opcion">Ver todos mis anuncios</a>
            </li>
            <li class="opcion-item">
                <a href="crearAnuncio.php" class="link-opcion">Crear nuevo anuncio</a>
            </li>
        </ul>
    </section>

    <section class="seccion-usuario">
        <h2 class="seccion-titulo">Gestión de Mensajes</h2>
        <ul class="lista-opciones">
            <li class="opcion-item">
                <a href="misMensajes.php" class="link-opcion">Visualizar mensajes enviados y recibidos</a>
            </li>
        </ul>
    </section>

    <section class="seccion-usuario">
        <h2 class="seccion-titulo">Servicios Adicionales</h2>
        <ul class="lista-opciones">
            <li class="opcion-item">
                <a href="solicitarFolleto.php" class="link-opcion">Solicitar folleto publicitario impreso</a>
            </li>
        </ul>
    </section>

    <section class="seccion-usuario">
        <h2 class="seccion-titulo">Sesión</h2>
        <ul class="lista-opciones">
            <li class="opcion-item">
                <a href="logout.php" class="link-opcion link-danger">Salir / Cerrar sesión</a>
            </li>
        </ul>
    </section>
    
    <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 1rem; border-radius: 8px; margin-top: 2rem;">
        <p style="margin: 0; color: #856404;">
            <strong>ℹ️ Nota:</strong> Las funcionalidades de cambio de datos solo muestran la interfaz. 
            La implementación completa con base de datos se realizará en próximas prácticas.
        </p>
    </div>
</div>

<?php
require_once("pie.inc.php");
?>
