<?php
/**
 * Funciones comunes: configuración, sesión, rutas, escape de HTML,
 * protección CSRF, control de acceso y mensajes flash.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

/** Devuelve un valor de config/config.php (o del ejemplo si aún no existe). */
function config(string $clave)
{
    static $config = null;

    if ($config === null) {
        $archivo = __DIR__ . '/../config/config.php';
        if (!file_exists($archivo)) {
            $archivo = __DIR__ . '/../config/config.example.php';
        }
        $config = require $archivo;
    }

    return $config[$clave] ?? null;
}

/** Ruta base pública de la aplicación, sin barra final. */
function base_url(): string
{
    static $base = null;

    if ($base === null) {
        $base = config('base_url');
        if ($base === null) {
            // Todas las páginas están en la raíz del proyecto.
            $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        }
    }

    return $base;
}

/** Construye una URL interna: url('catalogo.php') -> /recueros-libres-gluten/catalogo.php */
function url(string $ruta = ''): string
{
    return base_url() . '/' . ltrim($ruta, '/');
}

/** Escapa texto para mostrarlo en HTML. */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

/** Formatea un importe en euros: 3.5 -> "3,50 €". */
function euros($importe): string
{
    return number_format((float) $importe, 2, ',', '.') . ' €';
}

function redirigir(string $ruta): void
{
    header('Location: ' . url($ruta));
    exit;
}

/* ---------- Usuario y permisos ---------- */

function usuario_logueado(): bool
{
    return isset($_SESSION['usuario_id']);
}

function usuario_es_admin(): bool
{
    return ($_SESSION['usuario_rol'] ?? '') === 'admin';
}

function requerir_login(): void
{
    if (!usuario_logueado()) {
        flash('Debes iniciar sesión para acceder a esa página.', 'error');
        redirigir('login.php');
    }
}

function requerir_admin(): void
{
    requerir_login();

    if (!usuario_es_admin()) {
        redirigir('catalogo.php');
    }
}

/* ---------- Protección CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Campo oculto para incluir en todos los formularios POST. */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valido(?string $token): bool
{
    return is_string($token) && hash_equals(csrf_token(), $token);
}

/** Corta la petición si el token CSRF del formulario no es válido. */
function verificar_csrf(string $redirigir_a): void
{
    if (!csrf_valido($_POST['csrf_token'] ?? null)) {
        flash('La sesión del formulario ha caducado. Inténtalo de nuevo.', 'error');
        redirigir($redirigir_a);
    }
}

/* ---------- Mensajes flash (se muestran una vez tras redirigir) ---------- */

function flash(string $mensaje, string $tipo = 'exito'): void
{
    $_SESSION['flash'] = ['mensaje' => $mensaje, 'tipo' => $tipo === 'error' ? 'error' : 'exito'];
}

function obtener_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

/* ---------- Subida de imágenes de producto ---------- */

/**
 * Valida y guarda la imagen subida en img/productos.
 * Devuelve el nombre del archivo, null si no se ha subido nada,
 * o lanza RuntimeException con un mensaje para el usuario.
 */
function guardar_imagen_producto(array $archivo): ?string
{
    if (($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('No se ha podido subir la imagen.');
    }

    $tamano_maximo = 2 * 1024 * 1024; // 2 MB
    if ($archivo['size'] > $tamano_maximo) {
        throw new RuntimeException('La imagen no puede superar los 2 MB.');
    }

    // Se comprueba el tipo real del archivo, no solo la extensión del nombre.
    $tipos_permitidos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $tipo_real = (new finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);

    if (!isset($tipos_permitidos[$tipo_real])) {
        throw new RuntimeException('Formato de imagen no permitido. Usa JPG, PNG o WEBP.');
    }

    $directorio = __DIR__ . '/../img/productos/';
    if (!is_dir($directorio) && !mkdir($directorio, 0755, true)) {
        throw new RuntimeException('No se ha podido crear la carpeta de imágenes.');
    }

    $nombre = 'producto_' . bin2hex(random_bytes(8)) . '.' . $tipos_permitidos[$tipo_real];

    if (!move_uploaded_file($archivo['tmp_name'], $directorio . $nombre)) {
        throw new RuntimeException('No se ha podido guardar la imagen en el servidor.');
    }

    return $nombre;
}
