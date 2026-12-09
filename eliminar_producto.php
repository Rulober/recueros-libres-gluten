<?php
require_once 'config/conexion.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('admin_productos.php');
}
verificar_csrf('admin_productos.php');

$id_producto = (int) ($_POST['id_producto'] ?? 0);

if ($id_producto <= 0) {
    flash('Producto no válido.', 'error');
    redirigir('admin_productos.php');
}

// Un producto que ya forma parte de pedidos no se borra, para no perder el histórico.
$stmt = $conn->prepare('SELECT COUNT(*) FROM detalle_pedido WHERE id_producto = ?');
$stmt->bind_param('i', $id_producto);
$stmt->execute();
$en_pedidos = (int) $stmt->get_result()->fetch_row()[0];
$stmt->close();

if ($en_pedidos > 0) {
    flash('No se puede eliminar un producto que ya pertenece a pedidos. Puedes deshabilitarlo.', 'error');
    redirigir('admin_productos.php');
}

$stmt = $conn->prepare('SELECT imagen FROM productos WHERE id_producto = ?');
$stmt->bind_param('i', $id_producto);
$stmt->execute();
$imagen = $stmt->get_result()->fetch_row()[0] ?? null;
$stmt->close();

$stmt = $conn->prepare('DELETE FROM productos WHERE id_producto = ?');
$stmt->bind_param('i', $id_producto);
$stmt->execute();
$stmt->close();

// Borra también las imágenes subidas desde el panel (no las de los productos de ejemplo).
if ($imagen && str_starts_with($imagen, 'producto_')) {
    @unlink(__DIR__ . '/img/productos/' . basename($imagen));
}

flash('Producto eliminado correctamente.');
redirigir('admin_productos.php');
