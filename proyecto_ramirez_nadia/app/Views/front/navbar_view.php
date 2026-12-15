<!-- barra de navegación -->
<?php
$cart_navbar = \Config\Services::cart();
$cantidad_carrito = $cart_navbar->totalItems();
?>

<?php
$session = session();
$nombre = $session->get('nombre');
$perfil = $session->get('perfil_id');
?>
<?php if ($perfil == 1): ?>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('principal') ?>">
                <img src="<?= base_url('assets/img/nuevoIcono.png') ?>" alt="Logo" width="100" height="120" class="mx-auto my-auto">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('crea_producto'); ?>">Gestionar productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('muestra_ventas'); ?>" tabindex="-1" aria-disabled="true">Gestionar Ventas</a>
                    </li>
                   
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?php echo base_url('crud_usuario'); ?>">Gestionar usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?php echo base_url('crud_categoria'); ?>">Gestionar categorias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('listar_consultas'); ?>" tabindex="-1" aria-disabled="true">Gestionar consultas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('logout'); ?>" tabindex="-1" aria-disabled="true">Cerrar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<?php elseif ($perfil == 2): ?>
    <!-- Client Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
    <div class="container-fluid">
        <a class="navbar-brand" href="principal">
            <img src="assets/img/nuevoIcono.png" alt="Logo" width="100" height="120" class="mx-auto my-auto">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarClient" aria-controls="navbarClient" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarClient">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <span class="nav-link">CLIENTE: <?php echo session('nombre'); ?></span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('principal'); ?>">Pagina principal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('categoria'); ?>">Catalogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('consulta_view'); ?>">Contactar</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link position-relative" href="<?php echo base_url('muestro'); ?>" title="Mi Carrito">
                        <i class="fas fa-shopping-cart" style="font-size: 1.2rem;"></i>
                        <?php if ($cantidad_carrito > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                <?= $cantidad_carrito ?>
                            </span>
                        <?php endif ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('mi_perfil') ?>" title="Mi perfil">
                        <i class="fas fa-user-circle me-1"></i> Mi perfil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('logout'); ?>">
                        <i class="fas fa-sign-out-alt"></i> CERRAR SESIÓN
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php else: ?>
    <!-- Guest Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container-fluid">
            <a class="navbar-brand" href="principal">
                <img src="assets/img/nuevoIcono.png" alt="Logo" width="100" height="120" class="mx-auto my-auto">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarGuest" aria-controls="navbarGuest" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarGuest">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?php echo base_url('principal'); ?>">INICIO</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?php echo base_url('categoria'); ?>">CATALOGO</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?php echo base_url('login'); ?>">INICIAR SESION</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="<?php echo base_url('registro'); ?>">REGISTRARSE</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<?php endif; ?>
