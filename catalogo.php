<?php
require_once 'config/conexion.php';

$es_admin = isset($_SESSION["usuario_rol"]) && $_SESSION["usuario_rol"] === "admin";

if ($es_admin) {
    $sql = "SELECT productos.*, categorias.nombre AS categoria 
            FROM productos 
            LEFT JOIN categorias ON productos.id_categoria = categorias.id_categoria
            ORDER BY productos.id_producto ASC";
} else {
    $sql = "SELECT productos.*, categorias.nombre AS categoria 
            FROM productos 
            LEFT JOIN categorias ON productos.id_categoria = categorias.id_categoria
            WHERE productos.disponible = TRUE
            ORDER BY productos.id_producto ASC";
}

$resultado = $conn->query($sql);

$titulo_pagina = 'Catálogo';
include 'includes/head.php';
?>

    <!-- Estilos críticos propios del catálogo para evitar conflictos con reglas antiguas -->
    <style>
        .grid-productos {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            align-items: stretch;
        }

        .producto {
            background: var(--blanco);
            border: 1px solid rgba(164, 117, 81, 0.22);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(36, 24, 18, 0.08);
            display: flex;
            flex-direction: column;
            width: 100%;
            min-width: 0;
            min-height: 430px;
            overflow: hidden;
        }

        .producto-img {
            width: 100%;
            height: 180px;
            min-height: 180px;
            max-height: 180px;
            border-radius: 18px;
            background: #f7f1e8;
            border: 1px solid rgba(201, 166, 70, 0.35);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            padding: 0;
        }

        .producto-img img.img-catalogo-final {
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;
            display: block;
            object-fit: contain;
            object-position: center center;
            border-radius: 18px;
            background: #f7f1e8;
        }

        .producto-img span {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dorado-suave);
            font-size: 4rem;
            font-weight: 900;
        }

        .categoria-producto {
            color: #5f554e;
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        .producto h2 {
            min-height: 52px;
            color: var(--marron-medio);
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .descripcion-producto {
            color: #5f554e;
            flex-grow: 1;
        }

        .producto .precio {
            display: block;
            color: var(--marron-oscuro);
            font-weight: 900;
            font-size: 1.3rem;
            margin: 18px 0;
        }

        .producto button {
            margin-top: auto;
            border: none;
            cursor: pointer;
            font-weight: 800;
            border-radius: 999px;
            padding: 13px 24px;
            transition: 0.2s;
            background: linear-gradient(135deg, var(--dorado), var(--dorado-suave));
            color: var(--marron-oscuro);
            box-shadow: 0 8px 18px rgba(201, 166, 70, 0.28);
        }

        .producto button:hover {
            transform: translateY(-2px);
        }

        .boton-deshabilitado {
            background: #d8d2ca !important;
            color: #5f554e !important;
            cursor: not-allowed !important;
            box-shadow: none !important;
        }

        .aviso-admin-producto {
            background: #fff3cd;
            color: #7a5a00;
            border: 1px solid #e0c36a;
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        @media (max-width: 900px) {
            .grid-productos {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .grid-productos {
                grid-template-columns: 1fr;
            }
        }
    </style>
<?php include 'includes/header.php'; ?>

<main class="contenedor">

    <section class="cabecera-pagina">
        <p class="etiqueta">Catálogo artesanal</p>
        <h1>Nuestras piezas sin gluten</h1>
        <p>
            Selección de productos disponibles para pedidos y encargos online.
            Los productos mostrados se obtienen desde la base de datos del proyecto.
        </p>
    </section>

    <?php include 'includes/mensaje.php'; ?>

    <section class="grid-productos">

        <?php if ($resultado && $resultado->num_rows > 0): ?>

            <?php while ($producto = $resultado->fetch_assoc()): ?>

                <?php
                    $nombre_imagen = $producto["imagen"] ?? "";
                    $ruta_imagen = "img/productos/" . $nombre_imagen;
                    $ruta_imagen_absoluta = __DIR__ . "/" . $ruta_imagen;
                    $tiene_imagen = !empty($nombre_imagen) && file_exists($ruta_imagen_absoluta);
                ?>

                <article class="producto">

                    <div class="producto-img">
                        <?php if ($tiene_imagen): ?>
                            <img 
                                src="<?= e(base_url()) ?>/<?php echo htmlspecialchars($ruta_imagen); ?>?v=<?php echo filemtime($ruta_imagen_absoluta); ?>" 
                                alt="<?php echo htmlspecialchars($producto["nombre"]); ?>"
                                class="img-catalogo-final"
                            >
                        <?php else: ?>
                            <span><?php echo strtoupper(substr($producto["nombre"], 0, 1)); ?></span>
                        <?php endif; ?>
                    </div>

                    <p class="categoria-producto">
                        <?php echo htmlspecialchars($producto["categoria"]); ?>
                    </p>

                    <?php if (!$producto["disponible"]): ?>
                        <p class="aviso-admin-producto">
                            Producto deshabilitado. Solo visible para administración.
                        </p>
                    <?php endif; ?>

                    <h2><?php echo htmlspecialchars($producto["nombre"]); ?></h2>

                    <p class="descripcion-producto">
                        <?php echo htmlspecialchars($producto["descripcion"]); ?>
                    </p>

                    <span class="precio">
                        <?php echo number_format($producto["precio"], 2, ",", "."); ?> €
                    </span>

                    <?php if ($producto["disponible"]): ?>
                        <button type="button" class="boton-anadir"
                                data-id="<?= (int) $producto["id_producto"] ?>"
                                data-nombre="<?= e($producto["nombre"]) ?>"
                                data-precio="<?= e($producto["precio"]) ?>">
                            Añadir al pedido
                        </button>
                    <?php else: ?>
                        <button disabled class="boton-deshabilitado">
                            No disponible
                        </button>
                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No hay productos disponibles actualmente.</p>

        <?php endif; ?>

    </section>

</main>

<script>
    const USUARIO_LOGUEADO = <?php echo isset($_SESSION["usuario_id"]) ? "true" : "false"; ?>;
</script>

<?php include 'includes/footer.php'; ?>
