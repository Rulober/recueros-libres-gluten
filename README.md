# Recuero´s libres de gluten

Tienda online para una panadería artesanal especializada en productos sin gluten.
Permite consultar el catálogo, registrarse, hacer pedidos y gestionar productos, pedidos y usuarios desde un panel de administración.

Proyecto final del **CFGS Desarrollo de Aplicaciones Web** (CESUR, 2026), revisado después para acercarlo a un entorno real: seguridad, validación en servidor y código más mantenible.

![Página de inicio](docs/capturas/01-inicio.jpg)

## Tecnologías

- **Backend:** PHP 8 (sin frameworks), mysqli con consultas preparadas
- **Base de datos:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (diseño responsive), JavaScript (ES6+, Fetch API)
- **Entorno:** XAMPP (Apache), Git

## Funcionalidades

**Clientes**
- Catálogo de productos con imagen, categoría, descripción y precio.
- Registro e inicio de sesión.
- Carrito con cantidades editables, guardado en el navegador (`localStorage`).
- Confirmación del pedido mediante una petición `fetch` a un endpoint JSON.
- Historial de pedidos con su estado y detalle.

**Administración** (acceso restringido al rol `admin`)
- Panel con resumen de productos, pedidos y usuarios.
- Alta, edición, activación/desactivación y borrado de productos, con subida de imágenes.
- Gestión de pedidos y cambio de estado: pendiente, preparado, entregado o cancelado.
- Listado de usuarios registrados.

| Catálogo | Pedido |
|---|---|
| ![Catálogo](docs/capturas/02-catalogo.jpg) | ![Pedido](docs/capturas/03-pedido.jpg) |

![Gestión de pedidos](docs/capturas/04-admin-pedidos.jpg)

## Seguridad y buenas prácticas

- **Consultas preparadas** en todos los accesos a la base de datos (protección frente a inyección SQL).
- **Contraseñas** guardadas con `password_hash()` y comprobadas con `password_verify()`.
- **Token CSRF** en todos los formularios y en la petición AJAX que confirma el pedido.
- **Acciones de administración solo por POST** (activar, desactivar, eliminar), nunca con enlaces GET.
- **El servidor recalcula el pedido**: el navegador solo envía id de producto y cantidad; precios, nombres y total se toman de la base de datos, y se rechazan cantidades no válidas o productos no disponibles.
- **Transacciones** al guardar el pedido y sus líneas: o se guarda todo o no se guarda nada.
- **Sesión:** cookies `HttpOnly` y `SameSite`, y nuevo identificador de sesión tras el login.
- **Mensajes de login genéricos**, para no revelar qué correos están registrados.
- **Subida de imágenes** validada por tipo real de archivo (no solo por la extensión) y por tamaño, con nombre aleatorio y sin ejecución de PHP en la carpeta.
- **Salida escapada** con `htmlspecialchars` en PHP y `textContent` en JavaScript (protección XSS).
- **Credenciales fuera del repositorio** (`config/config.php` está en `.gitignore`) y errores internos registrados en el log, no mostrados al usuario.
- `.htaccess` que bloquea el acceso directo a `config/`, `includes/` y `database/`.

## Estructura

```text
├── config/
│   ├── config.example.php   # Plantilla de configuración (copiar como config.php)
│   └── conexion.php         # Conexión mysqli
├── includes/
│   ├── funciones.php        # Sesión, rutas, CSRF, permisos, mensajes flash, subida de imágenes
│   ├── head.php · header.php · footer.php · mensaje.php
├── css/estilos.css
├── js/app.js                # Carrito y confirmación del pedido
├── img/productos/          # Ilustraciones SVG originales
├── tools/generar_ilustraciones.py
├── database/recueros_gluten_free.sql   # Estructura y datos de ejemplo
├── docs/capturas/
├── index.php · catalogo.php · carrito.php · mis_pedidos.php · login.php · registro.php
├── procesar_pedido.php      # Endpoint JSON que registra el pedido
└── admin*.php + acciones de administración (guardar, actualizar, eliminar…)
```

## Instalación local (XAMPP)

1. Clona el repositorio dentro de `htdocs`:
   ```bash
   cd /Applications/XAMPP/xamppfiles/htdocs   # Windows: C:\xampp\htdocs
   git clone https://github.com/Rulober/recueros-libres-gluten.git
   ```
2. Arranca **Apache** y **MySQL** desde XAMPP.
3. En phpMyAdmin, crea una base de datos vacía llamada `recueros_gluten_free` (cotejamiento `utf8mb4_unicode_ci`) e importa `database/recueros_gluten_free.sql`.
4. Copia `config/config.example.php` como `config/config.php` y revisa los datos de conexión.
5. Abre <http://localhost/recueros-libres-gluten/>.

La aplicación detecta sola la carpeta en la que está instalada, así que funciona aunque el directorio tenga otro nombre.

### Usuarios de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@recueros.test` | `Admin1234` |
| Cliente | `cliente@recueros.test` | `Cliente1234` |

## Imágenes

Las ilustraciones de los productos (`img/productos/*.svg`) son originales y se generan con el script `tools/generar_ilustraciones.py`, por lo que no tienen derechos de terceros:

```bash
python3 tools/generar_ilustraciones.py img/productos
```

## Posibles mejoras

- Pasarela de pago y correos de confirmación del pedido.
- Paginación y búsqueda en el catálogo y en el panel de administración.
- Recuperación de contraseña.
- Separar la lógica en controladores y vistas (patrón MVC) y añadir tests automatizados.
- Despliegue en un hosting con HTTPS.

## Autor

**Raúl Borrero Bernal** · [LinkedIn](https://www.linkedin.com/in/raul-borrero-bernal) · [GitHub](https://github.com/Rulober)
