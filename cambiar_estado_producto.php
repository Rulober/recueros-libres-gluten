<?php
require_once 'config/conexion.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('admin_productos.php');
}
verificar_csrf('admin_productos.php');

$id_producto = (int) ($_POST['id_producto'] ?? 0);
$disponible = (int) ($_POST['disponible'] ?? -1);

if ($id_producto <= 0 || !in_array($disponible, [0, 1], true)) {
    flash('Parámetros no válidos.', 'error');
    redirigir('admin_productos.php');
}

$stmt = $conn->prepare('UPDATE productos SET disponible = ? WHERE id_producto = ?');
$stmt->bind_param('ii', $disponible, $id_producto);
$stmt->execute();
$stmt->close();

flash($disponible ? 'Producto activado.' : 'Producto deshabilitado. Ya no aparece en el catálogo público.');
redirigir('admin_productos.php');
