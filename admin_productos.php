<?php
require_once 'config/conexion.php';

requerir_admin();

$sql_categorias = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC";
$categorias = $conn->query($sql_categorias)->fetch_all(MYSQLI_ASSOC);

$sql_productos = "SELECT productos.*, categorias.nombre AS categoria
                  FROM productos
                  LEFT JOIN categorias ON productos.id_categoria = categorias.id_categoria
                  ORDER BY productos.id_producto DESC";
$productos = $conn->query($sql_productos);

$titulo_pagina = 'Gestión de productos';
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<main class="contenedor">

    <section class="cabecera-pagina">
        <p class="etiqueta">Gestión del catálogo</p>
        <h1>Productos</h1>
        <p>
            Desde esta pantalla el administrador puede añadir nuevos productos, modificar descripciones,
            asignar imágenes, deshabilitar productos sin eliminarlos de la base de datos o borrarlos
            definitivamente.
        </p>
    </section>

    <?php include 'includes/mensaje.php'; ?>

    <section class="formulario-card formulario-admin-producto">
        <p class="etiqueta">Nuevo producto</p>
        <h2>Añadir producto al catálogo</h2>

        <form method="POST" action="guardar_producto.php" enctype="multipart/form-data">
            <?= csrf_campo() ?>
            <label for="nombre">Nombre del producto *</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ejemplo: Recuero Especial" required>

            <label for="id_categoria">Categoría *</label>
            <select id="id_categoria" name="id_categoria" required>
                <option value="">Selecciona una categoría</option>
                <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo $categoria["id_categoria"]; ?>">
                            <?php echo htmlspecialchars($categoria["nombre"]); ?>
                        </option>
                <?php endforeach; ?>
            </select>

            <label for="descripcion">Descripción *</label>
            <textarea id="descripcion" name="descripcion" rows="5" placeholder="Descripción comercial del producto" required></textarea>

            <label for="precio">Precio *</label>
            <input type="number" id="precio" name="precio" min="0.01" step="0.01" placeholder="3.95" required>

            <label for="imagen">Imagen del producto</label>
            <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
            <small class="ayuda-campo">JPG, PNG o WEBP. Máximo 2 MB.</small>

            <button type="submit">Guardar producto</button>
        </form>
    </section>

    <section class="tabla-admin tabla-productos-admin">
        <h2>Catálogo actual</h2>

        <table class="tabla-productos-ajustada">
            <colgroup>
                <col class="col-imagen">
                <col class="col-id">
                <col class="col-producto">
                <col class="col-categoria">
                <col class="col-descripcion">
                <col class="col-precio">
                <col class="col-visible">
                <col class="col-acciones">
            </colgroup>
            <thead>

            <tbody>
                <?php if ($productos && $productos->num_rows > 0): ?>
                    <?php while ($producto = $productos->fetch_assoc()): ?>
                        <tr>
                            <td class="celda-imagen-producto">
                                <?php if (!empty($producto["imagen"])): ?>
                                    <a 
                                        class="boton-ver-imagen" 
                                        href="<?= e(base_url()) ?>/img/productos/<?php echo htmlspecialchars($producto["imagen"]); ?>" 
                                        target="_blank"
                                        title="Ver imagen de <?php echo htmlspecialchars($producto["nombre"]); ?>"
                                    >
                                        📷
                                        <span>Ver</span>
                                    </a>
                                <?php else: ?>
                                    <span class="sin-imagen">Sin imagen</span>
                                <?php endif; ?>
                            </td>

                            <td>#<?php echo $producto["id_producto"]; ?></td>

                            <td>
                                <?php $id_form = 'editar-' . (int) $producto["id_producto"]; ?>
                                <form id="<?= $id_form ?>" method="POST" action="actualizar_producto.php" enctype="multipart/form-data" class="form-editar-producto">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="id_producto" value="<?= (int) $producto["id_producto"] ?>">
                                </form>
                                <input form="<?= $id_form ?>" type="text" name="nombre" value="<?= e($producto["nombre"]) ?>" aria-label="Nombre" required>
                            </td>

                            <td>
                                <select form="<?= $id_form ?>" name="id_categoria" aria-label="Categoría">
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?php echo $cat["id_categoria"]; ?>" <?php echo $cat["id_categoria"] == $producto["id_categoria"] ? "selected" : ""; ?>>
                                            <?php echo htmlspecialchars($cat["nombre"]); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>

                            <td>
                                <textarea form="<?= $id_form ?>" class="descripcion-tabla-producto" name="descripcion" rows="3" aria-label="Descripción" required><?php echo htmlspecialchars($producto["descripcion"]); ?></textarea>
                            </td>

                            <td>
                                <input form="<?= $id_form ?>" type="number" name="precio" step="0.01" min="0.01" value="<?= e($producto["precio"]) ?>" aria-label="Precio" required>
                            </td>

                            <td>
                                <?php if ($producto["disponible"]): ?>
                                    <span class="estado entregado">Sí</span>
                                <?php else: ?>
                                    <span class="estado pendiente">No</span>
                                <?php endif; ?>
                            </td>

                            <td class="acciones-tabla">
                                <input form="<?= $id_form ?>" class="input-imagen-tabla" type="file" name="imagen" accept="image/jpeg,image/png,image/webp" aria-label="Nueva imagen">
                                <button form="<?= $id_form ?>" type="submit">Guardar</button>

                                <form method="POST" action="cambiar_estado_producto.php" class="form-inline">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="id_producto" value="<?= (int) $producto["id_producto"] ?>">
                                    <?php if ($producto["disponible"]): ?>
                                        <input type="hidden" name="disponible" value="0">
                                        <button type="submit" class="boton-mini oscuro">Deshabilitar</button>
                                    <?php else: ?>
                                        <input type="hidden" name="disponible" value="1">
                                        <button type="submit" class="boton-mini">Activar</button>
                                    <?php endif; ?>
                                </form>

                                <form method="POST" action="eliminar_producto.php" class="form-inline"
                                      onsubmit="return confirm('¿Seguro que quieres eliminar este producto definitivamente?');">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="id_producto" value="<?= (int) $producto["id_producto"] ?>">
                                    <button type="submit" class="boton-mini peligro">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">No hay productos registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
