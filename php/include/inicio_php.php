<body>
<header class="main-header">
    <div class="header-container">
        <div class="logo-area">
            <a href="<?php echo $base_url; ?>index.php" class="logo-link">
                <img src="<?php echo $base_url; ?>icons/logo.png" alt="Logo del sitio" class="logo-img">
            </a>
        </div>

        <nav class="main-nav">
            <ul>
                <li><a href="<?php echo $base_url; ?>index.php">🏡 Inicio</a></li>
                <li><a href="<?php echo $base_url; ?>busqueda.php">🔍 Buscar</a></li>
                <?php if(isset($_SESSION['usuario'])): ?>
                <li><a href="<?php echo $base_url; ?>misMensajes.php">💬 Mensajes</a></li>
                <li class="user-menu"><a href="<?php echo $base_url; ?>usuarioRegistrado.php">👤 Mi Cuenta</a></li>
                <li><a href="<?php echo $base_url; ?>logout.php">🚪 Cerrar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <?php if(!isset($_SESSION['usuario'])): ?>
        <form id="formLogin" action="<?php echo $base_url; ?>controlAcceso.php" method="post" class="login-form">
            <input id="usuario" name="usuario" placeholder="Usuario">
            <input id="password" name="password" type="password" placeholder="Contraseña">
            <button type="submit" class="btn-login">Login</button>
            <a href="<?php echo $base_url; ?>registro.php" class="btn-register">Regístrate</a>
        </form>
        <?php endif; ?>
    </div>
</header>
<main id="main-content">
