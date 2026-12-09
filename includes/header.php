<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);

/** Clase "activo" para el enlace de la página actual. */
$activo = fn(string $pagina): string => $pagina_actual === $pagina ? 'activo' : '';
?>
</head>
<body>

<header class="cabecera">
    <nav class="navbar" aria-label="Navegación principal">
        <a href="<?= e(url('index.php')) ?>" class="logo">
            Recuero´s <span>libres de gluten</span>
        </a>

        <ul class="menu">
            <li><a href="<?= e(url('index.php')) ?>" class="<?= $activo('index.php') ?>">Inicio</a></li>
            <li><a href="<?= e(url('catalogo.php')) ?>" class="<?= $activo('catalogo.php') ?>">Catálogo</a></li>

            <?php if (usuario_logueado()): ?>
                <li><a href="<?= e(url('carrito.php')) ?>" class="<?= $activo('carrito.php') ?>">Pedido</a></li>
                <li><a href="<?= e(url('mis_pedidos.php')) ?>" class="<?= $activo('mis_pedidos.php') ?>">Mis pedidos</a></li>

                <?php if (usuario_es_admin()): ?>
                    <li><a href="<?= e(url('admin.php')) ?>" class="<?= $activo('admin.php') ?>">Admin</a></li>
                <?php endif; ?>

                <li><span class="usuario-menu">Hola, <?= e($_SESSION['usuario_nombre']) ?></span></li>
                <li><a href="<?= e(url('logout.php')) ?>" class="boton-menu">Cerrar sesión</a></li>
            <?php else: ?>
                <li><a href="<?= e(url('login.php')) ?>" class="<?= $activo('login.php') ?>">Acceso</a></li>
                <li><a href="<?= e(url('registro.php')) ?>" class="boton-menu <?= $activo('registro.php') ?>">Registro</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
