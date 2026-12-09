<?php
require_once 'config/conexion.php';

requerir_admin();

$total_productos = 0;
$total_usuarios = 0;
$total_pedidos = 0;

$sql_productos = "SELECT COUNT(*) AS total FROM productos";
$resultado_productos = $conn->query($sql_productos);
if ($resultado_productos) {
    $total_productos = $resultado_productos->fetch_assoc()["total"];
}

$sql_usuarios = "SELECT COUNT(*) AS total FROM usuarios";
$resultado_usuarios = $conn->query($sql_usuarios);
if ($resultado_usuarios) {
    $total_usuarios = $resultado_usuarios->fetch_assoc()["total"];
}

$sql_pedidos = "SELECT COUNT(*) AS total FROM pedidos";
$resultado_pedidos = $conn->query($sql_pedidos);
if ($resultado_pedidos) {
    $total_pedidos = $resultado_pedidos->fetch_assoc()["total"];
}

$sql_productos_tabla = "SELECT productos.id_producto, productos.nombre, categorias.nombre AS categoria, productos.precio, productos.disponible
                        FROM productos
                        LEFT JOIN categorias ON productos.id_categoria = categorias.id_categoria
                        ORDER BY productos.id_producto ASC";

$productos = $conn->query($sql_productos_tabla);

$titulo_pagina = 'Administración';
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

    <main class="contenedor">

        <section class="cabecera-pagina">
            <p class="etiqueta">Panel interno</p>
            <h1>Administración</h1>
            <p>
                Panel reservado para usuarios con rol de administrador. Desde esta zona se representa
                la gestión básica de productos, usuarios y pedidos de la aplicación.
            </p>
        </section>

        <section class="grid-admin">
            <a href="<?= e(base_url()) ?>/admin_productos.php" class="tarjeta-admin enlace-admin">
                <h2>Productos</h2>
                <strong><?php echo $total_productos; ?></strong>
                <p>Acceder a la gestión del catálogo, edición de productos, imágenes y disponibilidad.</p>
            </a>

            <a href="<?= e(base_url()) ?>/admin_pedidos.php" class="tarjeta-admin enlace-admin">
                <h2>Pedidos</h2>
                <strong><?php echo $total_pedidos; ?></strong>
                <p>Consultar pedidos recibidos, revisar detalles y actualizar estados.</p>
            </a>

            <a href="<?= e(base_url()) ?>/admin_usuarios.php" class="tarjeta-admin enlace-admin">
                <h2>Usuarios</h2>
                <strong><?php echo $total_usuarios; ?></strong>
                <p>Consultar usuarios registrados, correos electrónicos, teléfonos y roles.</p>
            </a>
        </section>

        <section class="tabla-admin">
            <h2>Productos registrados</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Disponible</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($productos && $productos->num_rows > 0): ?>
                        <?php while ($producto = $productos->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $producto["id_producto"]; ?></td>
                                <td><?php echo htmlspecialchars($producto["nombre"]); ?></td>
                                <td><?php echo htmlspecialchars($producto["categoria"]); ?></td>
                                <td><?php echo number_format($producto["precio"], 2, ",", "."); ?> €</td>
                                <td>
                                    <?php if ($producto["disponible"]): ?>
                                        <span class="estado entregado">Sí</span>
                                    <?php else: ?>
                                        <span class="estado pendiente">No</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No hay productos registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>
