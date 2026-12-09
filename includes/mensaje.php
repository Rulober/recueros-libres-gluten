<?php
/**
 * Muestra un aviso de éxito o error.
 * Usa $mensaje / $tipo_mensaje si la página los define; si no, el mensaje flash de la sesión.
 */
if (empty($mensaje)) {
    $flash = obtener_flash();
    $mensaje = $flash['mensaje'] ?? '';
    $tipo_mensaje = $flash['tipo'] ?? '';
}
?>
<?php if (!empty($mensaje)): ?>
    <div class="mensaje <?= $tipo_mensaje === 'error' ? 'error' : 'exito' ?>" role="alert">
        <?php if ($tipo_mensaje === 'error'): ?>
            <span class="icono-warning">!</span>
        <?php else: ?>
            <span class="icono-exito">✓</span>
        <?php endif; ?>
        <span><?= e($mensaje) ?></span>
    </div>
<?php endif; ?>
