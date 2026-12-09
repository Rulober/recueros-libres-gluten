<?php
require_once 'config/conexion.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('admin_pedidos.php');
}
verificar_csrf('admin_pedidos.php');

$id_pedido = (int) ($_POST['id_pedido'] ?? 0);
$estado = $_POST['estado'] ?? '';
$estados_permitidos = ['pendiente', 'preparado', 'entregado', 'cancelado'];

if ($id_pedido <= 0 || !in_array($estado, $estados_permitidos, true)) {
    flash('Datos de pedido no válidos.', 'error');
    redirigir('admin_pedidos.php');
}

$stmt = $conn->prepare('UPDATE pedidos SET estado = ? WHERE id_pedido = ?');
$stmt->bind_param('si', $estado, $id_pedido);
$stmt->execute();
$stmt->close();

flash("Pedido #$id_pedido marcado como $estado.");
redirigir('admin_pedidos.php');
