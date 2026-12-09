<?php
/**
 * Configuración de ejemplo.
 *
 * Copia este archivo como config/config.php y ajusta los valores a tu entorno.
 * config/config.php está excluido del repositorio (.gitignore) para no publicar credenciales.
 */

return [
    'db' => [
        'host'     => 'localhost',
        'usuario'  => 'root',
        'password' => '',
        'nombre'   => 'recueros_gluten_free',
    ],

    // Ruta pública de la aplicación. Déjalo en null para detectarla automáticamente
    // (por ejemplo "/recueros-libres-gluten" si está en htdocs/recueros-libres-gluten).
    'base_url' => null,

    // Muestra errores detallados. Debe ser false en producción.
    'debug' => false,
];
