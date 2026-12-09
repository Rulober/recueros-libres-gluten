/**
 * Carrito de Recuero´s libres de gluten.
 *
 * El carrito se guarda en localStorage como [{ id, nombre, precio, cantidad }].
 * Nombre y precio solo se usan para mostrar el resumen: al confirmar se envían
 * únicamente id y cantidad, y el servidor recalcula los importes con la base de datos.
 */

const APP = window.APP || { baseUrl: "", usuarioLogueado: false, csrfToken: "" };
const CLAVE_CARRITO = "carritoRecuero";
const CANTIDAD_MAXIMA = 50;

const url = (ruta) => `${APP.baseUrl}/${ruta}`;
const formatearEuros = (importe) => importe.toFixed(2).replace(".", ",") + " €";

/* ---------- Almacenamiento ---------- */

function obtenerCarrito() {
    try {
        const carrito = JSON.parse(localStorage.getItem(CLAVE_CARRITO)) || [];
        // Descarta líneas antiguas o manipuladas que no tengan un id válido.
        return carrito.filter((p) => Number.isInteger(p.id) && p.id > 0 && Number.isInteger(p.cantidad) && p.cantidad > 0);
    } catch {
        return [];
    }
}

function guardarCarrito(carrito) {
    localStorage.setItem(CLAVE_CARRITO, JSON.stringify(carrito));
    actualizarContador();
}

/* ---------- Avisos ---------- */

function mostrarAviso(texto, tipo = "exito") {
    let aviso = document.getElementById("aviso-flotante");

    if (!aviso) {
        aviso = document.createElement("div");
        aviso.id = "aviso-flotante";
        aviso.setAttribute("role", "status");
        document.body.appendChild(aviso);
    }

    aviso.textContent = texto;
    aviso.className = `aviso-flotante ${tipo} visible`;

    clearTimeout(aviso.temporizador);
    aviso.temporizador = setTimeout(() => aviso.classList.remove("visible"), 2500);
}

function actualizarContador() {
    const enlacePedido = document.querySelector('.menu a[href$="carrito.php"]');
    if (!enlacePedido) return;

    const unidades = obtenerCarrito().reduce((total, p) => total + p.cantidad, 0);
    enlacePedido.textContent = unidades > 0 ? `Pedido (${unidades})` : "Pedido";
}

/* ---------- Catálogo ---------- */

function agregarProducto(boton) {
    if (!APP.usuarioLogueado) {
        if (confirm("Debes iniciar sesión para añadir productos al pedido.\n\n¿Quieres ir ahora a la pantalla de acceso?")) {
            window.location.href = url("login.php");
        }
        return;
    }

    const id = parseInt(boton.dataset.id, 10);
    const nombre = boton.dataset.nombre;
    const precio = parseFloat(boton.dataset.precio);

    const carrito = obtenerCarrito();
    const existente = carrito.find((p) => p.id === id);

    if (existente) {
        if (existente.cantidad >= CANTIDAD_MAXIMA) {
            mostrarAviso(`Máximo ${CANTIDAD_MAXIMA} unidades por producto.`, "error");
            return;
        }
        existente.cantidad++;
    } else {
        carrito.push({ id, nombre, precio, cantidad: 1 });
    }

    guardarCarrito(carrito);
    mostrarAviso(`${nombre} se ha añadido al pedido.`);
}

/* ---------- Página del pedido ---------- */

function crearElemento(etiqueta, clase, texto) {
    const elemento = document.createElement(etiqueta);
    if (clase) elemento.className = clase;
    if (texto !== undefined) elemento.textContent = texto;
    return elemento;
}

function crearBoton(texto, clase, alPulsar) {
    const boton = crearElemento("button", clase, texto);
    boton.type = "button";
    boton.addEventListener("click", alPulsar);
    return boton;
}

function mostrarCarrito() {
    const lista = document.getElementById("lista-carrito");
    const totalCarrito = document.getElementById("total-carrito");
    const botonConfirmar = document.getElementById("boton-confirmar");

    if (!lista || !totalCarrito) return;

    const carrito = obtenerCarrito();
    lista.replaceChildren();

    if (carrito.length === 0) {
        lista.appendChild(crearElemento("p", "", "No hay productos añadidos al pedido."));
        totalCarrito.textContent = formatearEuros(0);
        if (botonConfirmar) botonConfirmar.disabled = true;
        return;
    }

    let total = 0;

    carrito.forEach((producto) => {
        const subtotal = producto.precio * producto.cantidad;
        total += subtotal;

        const info = crearElemento("div", "info-carrito");
        info.append(
            crearElemento("strong", "", producto.nombre),
            crearElemento("p", "", `Precio unidad: ${formatearEuros(producto.precio)}`),
            crearElemento("p", "", `Subtotal: ${formatearEuros(subtotal)}`)
        );

        const acciones = crearElemento("div", "acciones-carrito");
        acciones.append(
            crearBoton("-", "", () => cambiarCantidad(producto.id, -1)),
            crearElemento("span", "", String(producto.cantidad)),
            crearBoton("+", "", () => cambiarCantidad(producto.id, +1)),
            crearBoton("Eliminar", "btn-eliminar", () => eliminarProducto(producto.id))
        );

        const item = crearElemento("div", "item-carrito");
        item.append(info, acciones);
        lista.appendChild(item);
    });

    totalCarrito.textContent = formatearEuros(total);
    if (botonConfirmar) botonConfirmar.disabled = false;
}

function cambiarCantidad(id, variacion) {
    const carrito = obtenerCarrito();
    const producto = carrito.find((p) => p.id === id);
    if (!producto) return;

    producto.cantidad = Math.min(producto.cantidad + variacion, CANTIDAD_MAXIMA);

    guardarCarrito(producto.cantidad <= 0 ? carrito.filter((p) => p.id !== id) : carrito);
    mostrarCarrito();
}

function eliminarProducto(id) {
    if (!confirm("¿Quieres eliminar este producto del pedido?")) return;

    guardarCarrito(obtenerCarrito().filter((p) => p.id !== id));
    mostrarCarrito();
}

function vaciarCarrito() {
    if (!confirm("¿Quieres vaciar todo el pedido?")) return;

    guardarCarrito([]);
    mostrarCarrito();
}

async function confirmarPedido(boton) {
    const carrito = obtenerCarrito();

    if (carrito.length === 0) {
        mostrarAviso("No hay productos en el pedido.", "error");
        return;
    }

    boton.disabled = true;

    try {
        const respuesta = await fetch(url("procesar_pedido.php"), {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": APP.csrfToken
            },
            body: JSON.stringify({
                productos: carrito.map(({ id, cantidad }) => ({ id, cantidad }))
            })
        });

        const resultado = await respuesta.json();

        if (resultado.success) {
            localStorage.removeItem(CLAVE_CARRITO);
            window.location.href = url("mis_pedidos.php");
            return;
        }

        mostrarAviso(resultado.mensaje, "error");
    } catch (error) {
        console.error(error);
        mostrarAviso("No se ha podido procesar el pedido. Revisa tu conexión.", "error");
    }

    boton.disabled = false;
}

/* ---------- Inicialización ---------- */

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".boton-anadir").forEach((boton) => {
        boton.addEventListener("click", () => agregarProducto(boton));
    });

    const botonConfirmar = document.getElementById("boton-confirmar");
    if (botonConfirmar) botonConfirmar.addEventListener("click", () => confirmarPedido(botonConfirmar));

    const botonVaciar = document.getElementById("boton-vaciar");
    if (botonVaciar) botonVaciar.addEventListener("click", vaciarCarrito);

    if (APP.usuarioLogueado) {
        actualizarContador();
    } else {
        // Al cerrar sesión no se conserva el pedido de otra persona en este navegador.
        localStorage.removeItem(CLAVE_CARRITO);
    }

    mostrarCarrito();
});
