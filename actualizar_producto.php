<?php
require_once 'config/conexion.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('admin_productos.php');
}
verificar_csrf('admin_productos.php');

$id_producto = (int) ($_POST['id_producto'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
$id_categoria = (int) ($_POST['id_categoria'] ?? 0);
$descripcion = trim($_POST['descripcion'] ?? '');
$precio = round((float) str_replace(',', '.', $_POST['precio'] ?? '0'), 2);

if ($id_producto <= 0 || $nombre === '' || mb_strlen($nombre) > 120 || $id_categoria <= 0 || $descripcion === '' || $precio <= 0) {
    flash('Datos de producto no válidos.', 'error');
    redirigir('admin_productos.php');
}

try {
    $imagen = guardar_imagen_producto($_FILES['imagen'] ?? []);
} catch (RuntimeException $e) {
    flash($e->getMessage(), 'error');
    redirigir('admin_productos.php');
}

if ($imagen !== null) {
    $stmt = $conn->prepare(
        'UPDATE productos SET id_categoria = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ? WHERE id_producto = ?'
    );
    $stmt->bind_param('issdsi', $id_categoria, $nombre, $descripcion, $precio, $imagen, $id_producto);
} else {
    $stmt = $conn->prepare(
        'UPDATE productos SET id_categoria = ?, nombre = ?, descripcion = ?, precio = ? WHERE id_producto = ?'
    );
    $stmt->bind_param('issdi', $id_categoria, $nombre, $descripcion, $precio, $id_producto);
}
$stmt->execute();
$stmt->close();

flash('Producto actualizado correctamente.');
redirigir('admin_productos.php');
