<?php
require_once 'config/conexion.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('admin_productos.php');
}
verificar_csrf('admin_productos.php');

$nombre = trim($_POST['nombre'] ?? '');
$id_categoria = (int) ($_POST['id_categoria'] ?? 0);
$descripcion = trim($_POST['descripcion'] ?? '');
$precio = round((float) str_replace(',', '.', $_POST['precio'] ?? '0'), 2);

if ($nombre === '' || mb_strlen($nombre) > 120 || $id_categoria <= 0 || $descripcion === '' || $precio <= 0) {
    flash('Faltan datos obligatorios o no son válidos.', 'error');
    redirigir('admin_productos.php');
}

try {
    $imagen = guardar_imagen_producto($_FILES['imagen'] ?? []);
} catch (RuntimeException $e) {
    flash($e->getMessage(), 'error');
    redirigir('admin_productos.php');
}

$stmt = $conn->prepare(
    'INSERT INTO productos (id_categoria, nombre, descripcion, precio, imagen, disponible) VALUES (?, ?, ?, ?, ?, 1)'
);
$stmt->bind_param('issds', $id_categoria, $nombre, $descripcion, $precio, $imagen);
$stmt->execute();
$stmt->close();

flash('Producto añadido correctamente.');
redirigir('admin_productos.php');
