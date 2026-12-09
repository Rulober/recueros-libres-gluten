<?php
/**
 * Recibe el carrito en JSON y registra el pedido.
 *
 * El cliente solo envía id de producto y cantidad: precios, nombres y total
 * se toman siempre de la base de datos para que no puedan manipularse desde el navegador.
 */
require_once 'config/conexion.php';

header('Content-Type: application/json; charset=utf-8');

function responder(bool $ok, string $mensaje, array $extra = [], int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode(['success' => $ok, 'mensaje' => $mensaje] + $extra);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método no permitido.', [], 405);
}

if (!usuario_logueado()) {
    responder(false, 'Debes iniciar sesión para confirmar el pedido.', [], 401);
}

if (!csrf_valido($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    responder(false, 'La sesión ha caducado. Recarga la página e inténtalo de nuevo.', [], 403);
}

$datos = json_decode(file_get_contents('php://input'), true);
$lineas = $datos['productos'] ?? null;

if (!is_array($lineas) || count($lineas) === 0) {
    responder(false, 'No hay productos en el pedido.', [], 422);
}

// Agrupa cantidades por producto y valida los datos recibidos.
const CANTIDAD_MAXIMA = 50;
$cantidades = [];

foreach ($lineas as $linea) {
    $id = filter_var($linea['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $cantidad = filter_var($linea['cantidad'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($id === false || $cantidad === false) {
        responder(false, 'El pedido contiene datos no válidos. Vacía el pedido y vuelve a añadir los productos.', [], 422);
    }

    $cantidades[$id] = ($cantidades[$id] ?? 0) + $cantidad;

    if ($cantidades[$id] > CANTIDAD_MAXIMA) {
        responder(false, 'La cantidad máxima por producto es ' . CANTIDAD_MAXIMA . ' unidades.', [], 422);
    }
}

// Obtiene de la base de datos los productos solicitados que están disponibles.
$marcadores = implode(',', array_fill(0, count($cantidades), '?'));
$stmt = $conn->prepare("SELECT id_producto, nombre, precio FROM productos WHERE disponible = 1 AND id_producto IN ($marcadores)");
$ids = array_keys($cantidades);
$stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
$stmt->execute();
$productos_bd = [];
foreach ($stmt->get_result() as $fila) {
    $productos_bd[(int) $fila['id_producto']] = $fila;
}
$stmt->close();

if (count($productos_bd) !== count($cantidades)) {
    responder(false, 'Algún producto del pedido ya no está disponible. Revisa tu pedido.', [], 409);
}

$total = 0.0;
foreach ($cantidades as $id => $cantidad) {
    $total += (float) $productos_bd[$id]['precio'] * $cantidad;
}

$conn->begin_transaction();

try {
    $id_usuario = (int) $_SESSION['usuario_id'];

    $stmt_pedido = $conn->prepare("INSERT INTO pedidos (id_usuario, total, estado, observaciones) VALUES (?, ?, 'pendiente', '')");
    $stmt_pedido->bind_param('id', $id_usuario, $total);
    $stmt_pedido->execute();
    $id_pedido = $conn->insert_id;
    $stmt_pedido->close();

    $stmt_detalle = $conn->prepare(
        'INSERT INTO detalle_pedido (id_pedido, id_producto, nombre_producto, cantidad, precio_unitario, subtotal)
         VALUES (?, ?, ?, ?, ?, ?)'
    );

    foreach ($cantidades as $id => $cantidad) {
        $nombre = $productos_bd[$id]['nombre'];
        $precio = (float) $productos_bd[$id]['precio'];
        $subtotal = $precio * $cantidad;

        $stmt_detalle->bind_param('iisidd', $id_pedido, $id, $nombre, $cantidad, $precio, $subtotal);
        $stmt_detalle->execute();
    }
    $stmt_detalle->close();

    $conn->commit();
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    error_log('Error al guardar el pedido: ' . $e->getMessage());
    responder(false, 'No se ha podido guardar el pedido. Inténtalo de nuevo.', [], 500);
}

flash("Pedido #$id_pedido confirmado correctamente. Total: " . euros($total) . '.');
responder(true, 'Pedido confirmado correctamente.', ['id_pedido' => $id_pedido, 'total' => round($total, 2)]);
