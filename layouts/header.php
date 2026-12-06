<header class="header-dashboard">
    <div class="menu-btn-container">
        <button id="menu-btn" class="menu-btn-opened" onclick="clickSideMenu(this)"></button>
    </div>
    <div class="logo">
        <img src="<?php echo $base ?>public/assets/images/logo.png" />
    </div>
    <div class="cerrar-sesion-container">
        <a id="cerrar-sesion-btn" href="<?php echo $base?>api/unsession_admin.php">Cerrar Sesión</a>
    </div>
</header>