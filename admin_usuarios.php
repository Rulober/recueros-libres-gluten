<?php
require_once 'config/conexion.php';

requerir_admin();

$sql = "SELECT id_usuario, nombre, apellidos, email, telefono, rol, fecha_registro
        FROM usuarios
        ORDER BY fecha_registro DESC";

$usuarios = $conn->query($sql);

$titulo_pagina = 'Usuarios';
include 'includes/head.php';
?>
<?php include 'includes/header.php'; ?>

<main class="contenedor">

    <section class="cabecera-pagina">
        <p class="etiqueta">Usuarios registrados</p>
        <h1>Usuarios</h1>
        <p>
            Esta sección permite consultar los usuarios registrados en la aplicación,
            incluyendo nombre, correo electrónico, teléfono y rol asignado.
        </p>
    </section>

    <section class="tabla-admin">
        <h2>Listado de usuarios</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre completo</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Fecha registro</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($usuarios && $usuarios->num_rows > 0): ?>
                    <?php while ($usuario = $usuarios->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $usuario["id_usuario"]; ?></td>
                            <td><?php echo htmlspecialchars($usuario["nombre"] . " " . $usuario["apellidos"]); ?></td>
                            <td><?php echo htmlspecialchars($usuario["email"]); ?></td>
                            <td><?php echo htmlspecialchars($usuario["telefono"] ?: "No indicado"); ?></td>
                            <td>
                                <?php if ($usuario["rol"] === "admin"): ?>
                                    <span class="estado preparado">Admin</span>
                                <?php else: ?>
                                    <span class="estado entregado">Cliente</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date("d/m/Y H:i", strtotime($usuario["fecha_registro"])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No hay usuarios registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
