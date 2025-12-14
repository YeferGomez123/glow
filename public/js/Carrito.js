document.addEventListener('DOMContentLoaded', () => {
    
    // --- ELEMENTOS DEL DOM ---
    const catalogo = document.getElementById('catalogo-productos');
    const contadorCarrito = document.getElementById('contador-carrito');
    const notificacion = document.getElementById('notificacion');

    // Si el contenedor de productos no se encuentra, detenemos el script para evitar errores.
    if (!catalogo) {
        console.error("Error: El contenedor con id='catalogo-productos' no fue encontrado.");
        return;
    }

    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];

    // --- FUNCIONES PRINCIPALES ---

    // Envía el estado actual del carrito a la base de datos
    async function sincronizarCarritoConDB() {
        try {
            await fetch('../../services/actualizar_carrito_db.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ carrito: carrito }),
            });
        } catch (error) {
            console.error('Error al sincronizar el carrito:', error);
        }
    }

    // Guarda el carrito en localStorage y llama a las funciones de actualización
    function guardarCarrito() {
        localStorage.setItem('carrito', JSON.stringify(carrito));
        actualizarTotalYGuardar();
        sincronizarCarritoConDB();
    }
    
    // Calcula el total y lo guarda en localStorage
    function actualizarTotalYGuardar() {
        const total = carrito.reduce((sum, producto) => sum + (producto.precio * producto.cantidad), 0);
        localStorage.setItem('totalCompra', total);
        actualizarContador();
    }

    // Actualiza el número que se ve en el ícono del carrito
    function actualizarContador() {
        const totalItems = carrito.reduce((sum, producto) => sum + producto.cantidad, 0);
        contadorCarrito.textContent = totalItems;
        contadorCarrito.style.display = totalItems > 0 ? 'block' : 'none';
    }

    // Muestra la notificación "Producto añadido al carrito"
    function mostrarNotificacion() {
        notificacion.style.display = 'block';
        setTimeout(() => {
            notificacion.style.display = 'none';
        }, 2000);
    }

    // Añade un producto al carrito o incrementa su cantidad
    function agregarAlCarrito(productoNuevo) {
        const productoExistente = carrito.find(p => p.id === productoNuevo.id);
        if (productoExistente) {
            productoExistente.cantidad++;
        } else {
            productoNuevo.cantidad = 1;
            carrito.push(productoNuevo);
        }
        guardarCarrito();
        mostrarNotificacion();
    }

    // Obtiene los datos de un producto desde los atributos del botón
    function obtenerDatosProducto(boton) {
        return {
            id: boton.dataset.id,
            nombre: boton.dataset.nombre,
            precio: parseFloat(boton.dataset.precio),
            imagen: boton.dataset.imagen // <- La línea clave es esta
    };
}
    // --- EVENT LISTENER PARA LOS BOTONES ---
    catalogo.addEventListener('click', e => {
        // Lógica para el botón "Agregar"
        if (e.target.classList.contains('btn-agregar')) {
            const producto = obtenerDatosProducto(e.target);
            agregarAlCarrito(producto);
        }

        // Lógica para el botón "Comprar ahora"
        if (e.target.classList.contains('btn-comprar')) {
            const producto = obtenerDatosProducto(e.target);
            producto.cantidad = 1;
            carrito = [producto];
            guardarCarrito();
            window.location.href = 'index.php?route=pago';
        }
    });

    // Carga inicial al abrir la página
    actualizarTotalYGuardar();
});

