<?php
?>

<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>
        <div id="sidebar-menu">
            <div class="logo-box">
                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-light.png" alt="" height="24">
                    </span>
                </a>
                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-dark.png" alt="" height="24">
                    </span>
                </a>
            </div>
            <ul id="side-menu">
                <li class="menu-title">Menu</li> 
                
                <li>
                    <a href="<?php echo $url; ?>usuarios_sistema">
                        <i data-feather="aperture"></i>
                        <span>Gestión de Usuarios</span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo $url; ?>clientes">
                        <i data-feather="aperture"></i>
                        <span>Clientes</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $url; ?>profesores">
                        <i data-feather="aperture"></i>
                        <span>Profesores</span>
                    </a>
                </li>
                                
                <li>
                    <a href="<?php echo $url; ?>especialidades">
                        <i data-feather="aperture"></i>
                        <span> Especialidades</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $url; ?>planes">
                        <i data-feather="aperture"></i>
                        <span> Planes Entrenamiento</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $url; ?>pagos"> 
                        <i data-feather="aperture"></i>
                        <span>Pagos</span>
                    </a>
                </li>

                
            </ul>
        </div>

        <div class="clearfix"></div>
    </div>
</div>

<?php
?>
