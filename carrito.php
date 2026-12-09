<?php
require_once 'includes/funciones.php';
requerir_login();

$titulo_pagina = 'Pedido';
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<main class="contenedor">

    <section class="cabecera-pagina">
        <p class="etiqueta">Resumen del pedido</p>
        <h1>Tu encargo</h1>
        <p>
            Desde esta pantalla puedes revisar los productos añadidos, modificar cantidades,
            eliminar artículos y confirmar el pedido para que quede registrado.
        </p>
    </section>

    <section class="pedido-card">
            <div id="lista-carrito"></div>

            <div class="total-pedido">
                <p>Total estimado:</p>
                <strong id="total-carrito">0,00 €</strong>
            </div>

            <button type="button" id="boton-confirmar">Confirmar pedido</button>
            <button type="button" class="boton-limpiar" id="boton-vaciar">Vaciar pedido</button>
        </section>

</main>

<?php include 'includes/footer.php'; ?>
