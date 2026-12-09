<?php
require_once 'includes/funciones.php';

$ruta_recuerazo = "img/productos/recuerazo.svg";
$ruta_recuerazo_absoluta = __DIR__ . "/" . $ruta_recuerazo;
$tiene_imagen_recuerazo = file_exists($ruta_recuerazo_absoluta);

$titulo_pagina = 'Inicio';
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<main>

    <section class="hero">
        <div class="hero-contenido">
            <p class="etiqueta">Panadería artesanal sin gluten</p>

            <h1>Pan artesanal sin gluten, elaborado con amor y cuidado.</h1>

            <p class="hero-texto">
                En Recuero´s libres de gluten elaboramos piezas de pan pensadas para personas
                que buscan calidad, sabor y seguridad alimentaria en cada pedido.
            </p>

            <div class="hero-botones">
                <a href="<?= e(base_url()) ?>/catalogo.php" class="boton-principal">
                    Ver catálogo
                </a>

                <?php if (!isset($_SESSION["usuario_id"])): ?>
                    <a href="<?= e(base_url()) ?>/registro.php" class="boton-secundario">
                        Crear cuenta
                    </a>
                <?php else: ?>
                    <a href="<?= e(base_url()) ?>/carrito.php" class="boton-secundario">
                        Ver pedido
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-tarjeta">
            <div class="hero-producto-img">
                <?php if ($tiene_imagen_recuerazo): ?>
                    <img
                        src="<?= e(base_url()) ?>/<?php echo htmlspecialchars($ruta_recuerazo); ?>?v=<?php echo filemtime($ruta_recuerazo_absoluta); ?>"
                        alt="Recuerazo artesanal"
                    >
                <?php else: ?>
                    <div class="pan-ilustracion">
                        <span></span>
                    </div>
                <?php endif; ?>
            </div>

            <h2>Especialidad de la casa</h2>
            <p>Recuerazo artesanal</p>
            <strong>Desde 3,95 €</strong>
        </div>
    </section>

    <section class="seccion">
        <div class="titulo-seccion">
            <p class="etiqueta">Nuestra propuesta</p>
            <h2>Una experiencia digital para una panadería especializada</h2>
        </div>

        <div class="grid-ventajas">
            <article class="tarjeta">
                <h3>Pedidos online</h3>
                <p>
                    Puedes consultar nuestro catálogo y realizar pedidos o encargos
                    desde la propia web.
                </p>
            </article>

            <article class="tarjeta">
                <h3>Productos sin gluten</h3>
                <p>
                    Disponemos de una variedad de productos sin gluten, especialmente pensados
                    para que nuestros clientes no tengan límites.
                </p>
            </article>

            <article class="tarjeta">
                <h3>Gestión sencilla</h3>
                <p>
                    El negocio puede revisar pedidos, controlar productos y organizar encargos
                    desde un panel interno.
                </p>
            </article>
        </div>
    </section>

    <section class="seccion destacada">
        <div>
            <p class="etiqueta">Calidad Recuero</p>
            <h2>Catálogo artesanal con identidad propia</h2>
            <p>
                Cada producto tiene una identidad diferenciada, manteniendo nuestra línea
                de marca, cercana, cuidadosa con nuestros clientes y orientada a la calidad.
            </p>
        </div>

        <a href="<?= e(base_url()) ?>/catalogo.php" class="boton-principal">
            Explorar productos
        </a>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
