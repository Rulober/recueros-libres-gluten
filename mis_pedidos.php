<?php
require_once 'config/conexion.php';

requerir_login();

$id_usuario = $_SESSION["usuario_id"];

$sql = "SELECT id_pedido, fecha_pedido, estado, total
        FROM pedidos
        WHERE id_usuario = ?
        ORDER BY fecha_pedido DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$pedidos = $stmt->get_result();

$titulo_pagina = 'Mis pedidos';
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<main class="contenedor">

    <section class="cabecera-pagina">
        <p class="etiqueta">Área de cliente</p>
        <h1>Mis pedidos</h1>
        <p>
            En esta sección puedes consultar los pedidos realizados, su estado actual
            y el detalle de los productos incluidos en cada encargo.
        </p>
    </section>

    <?php include 'includes/mensaje.php'; ?>

    <section class="tabla-admin">

        <?php if ($pedidos && $pedidos->num_rows > 0): ?>

            <?php while ($pedido = $pedidos->fetch_assoc()): ?>

                <article class="pedido-admin-card">

                    <div class="pedido-admin-cabecera">
                        <div>
                            <h3>Pedido #<?php echo $pedido["id_pedido"]; ?></h3>
                            <p>Fecha: <?php echo date("d/m/Y H:i", strtotime($pedido["fecha_pedido"])); ?></p>
                        </div>

                        <div class="pedido-admin-resumen">
                            <span class="estado <?php echo htmlspecialchars($pedido["estado"]); ?>">
                                <?php echo ucfirst($pedido["estado"]); ?>
                            </span>

                            <strong>
                                <?php echo number_format($pedido["total"], 2, ",", "."); ?> €
                            </strong>
                        </div>
                    </div>

                    <div class="detalle-productos-admin">
                        <h4>Productos del pedido</h4>

                        <table>
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio unidad</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $sql_detalle = "SELECT nombre_producto, cantidad, precio_unitario, subtotal
                                                FROM detalle_pedido
                                                WHERE id_pedido = ?";

                                $stmt_detalle = $conn->prepare($sql_detalle);
                                $stmt_detalle->bind_param("i", $pedido["id_pedido"]);
                                $stmt_detalle->execute();
                                $detalle = $stmt_detalle->get_result();
                                ?>

                                <?php if ($detalle && $detalle->num_rows > 0): ?>
                                    <?php while ($linea = $detalle->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($linea["nombre_producto"]); ?></td>
                                            <td><?php echo $linea["cantidad"]; ?></td>
                                            <td><?php echo number_format($linea["precio_unitario"], 2, ",", "."); ?> €</td>
                                            <td><?php echo number_format($linea["subtotal"], 2, ",", "."); ?> €</td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4">No hay productos asociados a este pedido.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php $stmt_detalle->close(); ?>
                            </tbody>
                        </table>
                    </div>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <section class="pedido-card">
                <p>No has realizado ningún pedido todavía.</p>
                <br>
                <a href="<?= e(base_url()) ?>/catalogo.php" class="boton-principal">
                    Ver catálogo
                </a>
            </section>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>
