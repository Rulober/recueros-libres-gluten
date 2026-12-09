<?php
require_once 'config/conexion.php';

requerir_admin();

$sql = "SELECT 
            pedidos.id_pedido,
            pedidos.fecha_pedido,
            pedidos.estado,
            pedidos.total,
            usuarios.nombre,
            usuarios.apellidos,
            usuarios.email
        FROM pedidos
        LEFT JOIN usuarios ON pedidos.id_usuario = usuarios.id_usuario
        ORDER BY pedidos.fecha_pedido DESC";

$pedidos = $conn->query($sql);

$titulo_pagina = 'Gestión de pedidos';
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<main class="contenedor">

    <section class="cabecera-pagina">
        <p class="etiqueta">Gestión interna</p>
        <h1>Pedidos recibidos</h1>
        <p>
            Desde esta pantalla el administrador puede consultar los pedidos realizados por los usuarios
            y actualizar su estado según el proceso de preparación.
        </p>
    </section>

    <?php include 'includes/mensaje.php'; ?>

    <section class="tabla-admin">
        <h2>Listado de pedidos</h2>

        <?php if ($pedidos && $pedidos->num_rows > 0): ?>

            <?php while ($pedido = $pedidos->fetch_assoc()): ?>

                <article class="pedido-admin-card">

                    <div class="pedido-admin-cabecera">
                        <div>
                            <h3>Pedido #<?php echo $pedido["id_pedido"]; ?></h3>
                            <p>
                                Cliente:
                                <strong>
                                    <?php echo htmlspecialchars($pedido["nombre"] . " " . $pedido["apellidos"]); ?>
                                </strong>
                            </p>
                            <p>Email: <?php echo htmlspecialchars($pedido["email"]); ?></p>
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
                                        <td colspan="4">No hay líneas de detalle para este pedido.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php $stmt_detalle->close(); ?>
                            </tbody>
                        </table>
                    </div>

                    <form class="form-estado-pedido" method="POST" action="actualizar_estado_pedido.php">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id_pedido" value="<?php echo $pedido["id_pedido"]; ?>">

                        <label for="estado_<?php echo $pedido["id_pedido"]; ?>">
                            Cambiar estado:
                        </label>

                        <select name="estado" id="estado_<?php echo $pedido["id_pedido"]; ?>">
                            <option value="pendiente" <?php echo $pedido["estado"] === "pendiente" ? "selected" : ""; ?>>
                                Pendiente
                            </option>
                            <option value="preparado" <?php echo $pedido["estado"] === "preparado" ? "selected" : ""; ?>>
                                Preparado
                            </option>
                            <option value="entregado" <?php echo $pedido["estado"] === "entregado" ? "selected" : ""; ?>>
                                Entregado
                            </option>
                            <option value="cancelado" <?php echo $pedido["estado"] === "cancelado" ? "selected" : ""; ?>>
                                Cancelado
                            </option>
                        </select>

                        <button type="submit">Actualizar estado</button>
                    </form>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No hay pedidos registrados todavía.</p>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>
