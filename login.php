<?php
require_once 'config/conexion.php';

if (usuario_logueado()) {
    redirigir('catalogo.php');
}

$mensaje = '';
$tipo_mensaje = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_valido($_POST['csrf_token'] ?? null)) {
        $mensaje = 'La sesión del formulario ha caducado. Inténtalo de nuevo.';
        $tipo_mensaje = 'error';
    } elseif ($email === '' || $password === '') {
        $mensaje = 'Debes introducir correo electrónico y contraseña.';
        $tipo_mensaje = 'error';
    } else {
        $stmt = $conn->prepare('SELECT id_usuario, nombre, password, rol FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($usuario && password_verify($password, $usuario['password'])) {
            // Nuevo identificador de sesión tras autenticarse (evita la fijación de sesión).
            session_regenerate_id(true);

            $_SESSION['usuario_id'] = (int) $usuario['id_usuario'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol'] = $usuario['rol'];

            redirigir($usuario['rol'] === 'admin' ? 'admin.php' : 'catalogo.php');
        }

        // Mismo mensaje en ambos casos para no revelar qué correos están registrados.
        $mensaje = 'Correo electrónico o contraseña incorrectos.';
        $tipo_mensaje = 'error';
    }
}

$titulo_pagina = 'Acceso';
include 'includes/head.php';
include 'includes/header.php';
?>

<main class="contenedor formulario-contenedor">

    <section class="formulario-card login-card">
        <p class="etiqueta">Acceso privado</p>
        <h1>Iniciar sesión</h1>
        <p class="texto-formulario">
            Accede para consultar pedidos y realizar nuevos encargos.
        </p>

        <?php include 'includes/mensaje.php'; ?>

        <form method="POST" action="<?= e(url('login.php')) ?>">
            <?= csrf_campo() ?>

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" placeholder="ejemplo@email.com"
                   value="<?= e($email) ?>" autocomplete="email" required>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Introduce tu contraseña"
                   autocomplete="current-password" required>

            <button type="submit">Entrar</button>
        </form>

        <p class="enlace-formulario">
            ¿No tienes cuenta? <a href="<?= e(url('registro.php')) ?>">Crear cuenta</a>
        </p>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
