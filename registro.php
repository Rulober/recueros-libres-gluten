<?php
require_once 'config/conexion.php';

if (usuario_logueado()) {
    redirigir('catalogo.php');
}

$mensaje = '';
$tipo_mensaje = '';
$nombre = $apellidos = $email = $telefono = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    $error = null;

    if (!csrf_valido($_POST['csrf_token'] ?? null)) {
        $error = 'La sesión del formulario ha caducado. Inténtalo de nuevo.';
    } elseif ($nombre === '' || $apellidos === '' || $email === '' || $password === '' || $password2 === '') {
        $error = 'Debes completar todos los campos obligatorios.';
    } elseif (mb_strlen($nombre) > 100 || mb_strlen($apellidos) > 150) {
        $error = 'El nombre o los apellidos son demasiado largos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $error = 'El correo electrónico no tiene un formato válido.';
    } elseif ($telefono !== '' && !preg_match('/^\+?[0-9 ]{9,15}$/', $telefono)) {
        $error = 'El teléfono no tiene un formato válido.';
    } elseif (strlen($password) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden.';
    }

    if ($error === null) {
        $stmt = $conn->prepare('SELECT 1 FROM usuarios WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $existe = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        if ($existe) {
            $error = 'Ya existe una cuenta registrada con ese correo electrónico.';
        }
    }

    if ($error === null) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO usuarios (nombre, apellidos, email, telefono, password, rol) VALUES (?, ?, ?, ?, ?, 'cliente')"
        );
        $stmt->bind_param('sssss', $nombre, $apellidos, $email, $telefono, $password_hash);
        $stmt->execute();
        $stmt->close();

        flash('Cuenta creada correctamente. Ya puedes iniciar sesión.');
        redirigir('login.php');
    }

    $mensaje = $error;
    $tipo_mensaje = 'error';
}

$titulo_pagina = 'Registro';
include 'includes/head.php';
include 'includes/header.php';
?>

<main class="contenedor formulario-contenedor">

    <section class="formulario-card">
        <p class="etiqueta">Área de cliente</p>
        <h1>Crear cuenta</h1>
        <p class="texto-formulario">
            Registro de usuario para realizar pedidos y encargos online.
        </p>

        <?php include 'includes/mensaje.php'; ?>

        <form method="POST" action="<?= e(url('registro.php')) ?>">
            <?= csrf_campo() ?>

            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" placeholder="Introduce tu nombre"
                   value="<?= e($nombre) ?>" maxlength="100" autocomplete="given-name" required>

            <label for="apellidos">Apellidos *</label>
            <input type="text" id="apellidos" name="apellidos" placeholder="Introduce tus apellidos"
                   value="<?= e($apellidos) ?>" maxlength="150" autocomplete="family-name" required>

            <label for="email">Correo electrónico *</label>
            <input type="email" id="email" name="email" placeholder="ejemplo@email.com"
                   value="<?= e($email) ?>" maxlength="150" autocomplete="email" required>

            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" placeholder="600 000 000"
                   value="<?= e($telefono) ?>" autocomplete="tel">

            <label for="password">Contraseña *</label>
            <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres"
                   minlength="8" autocomplete="new-password" required>

            <label for="password2">Confirmar contraseña *</label>
            <input type="password" id="password2" name="password2" placeholder="Repite la contraseña"
                   minlength="8" autocomplete="new-password" required>

            <button type="submit">Crear cuenta</button>
        </form>

        <p class="enlace-formulario">
            ¿Ya tienes cuenta? <a href="<?= e(url('login.php')) ?>">Iniciar sesión</a>
        </p>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
