/* =========================================================
   1. FUNCIONES GLOBALES DE RENDERIZADO Y BÚSQUEDA (POS)
   ========================================================= */

// Función maestra para dibujar tarjetas en el POS
function renderizarTarjetas(listaProductos) {
    const grid = document.getElementById('grid-productos');
    if (!grid) return; // Si no estamos en la pestaña ventas, salir

    grid.innerHTML = ''; // Limpiamos el grid

    if (listaProductos.length === 0) {
        grid.innerHTML = '<p style="padding:20px; color:#666; width:100%; text-align:center;">No se encontraron coincidencias.</p>';
        return;
    }

    // Generamos el HTML string de cada producto
    const htmlString = listaProductos.map(prod => {
        // Formato de moneda
        const precioF = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(prod.precio);
        
        return `
            <div class="product-card ${prod.clase_agotado}">
                <div class="card-img-container" onclick="agregarAlCarrito('${prod.codigo}')">
                    <img src="${prod.imagen_final}" alt="${prod.nombre}" loading="lazy">
                    <span class="stock-badge">${prod.texto_stock}</span>
                </div>
                <div class="card-info">
                    <h4>${prod.nombre}</h4>
                    <p class="card-price">${precioF}</p>
                    <button class="btn-card-add" onclick="agregarAlCarrito('${prod.codigo}')">
                        AGREGAR
                    </button>
                </div>
            </div>
        `;
    }).join('');

    grid.innerHTML = htmlString;
}

// Función de Búsqueda Inteligente
function filtrarProductosJS() {
    const input = document.getElementById('buscador-pos');
    if (!input) return;
    
    // Verificamos si la variable global INVENTARIO_COMPLETO existe (viene desde PHP)
    if (typeof INVENTARIO_COMPLETO === 'undefined') return;

    const termino = input.value.toLowerCase().trim();

    if (termino === '') {
        // Si borra el texto, volvemos a mostrar solo el TOP 10
        renderizarTarjetas(INVENTARIO_COMPLETO.slice(0, 10));
    } else {
        // Si escribe, buscamos en TODO el array (Nombre o Código)
        const filtrados = INVENTARIO_COMPLETO.filter(prod => 
            prod.nombre.toLowerCase().includes(termino) || 
            prod.codigo.toLowerCase().includes(termino)
        );
        renderizarTarjetas(filtrados);
    }
}

/* =========================================================
   2. FUNCIONES GLOBALES DE ACCIÓN (Agregar, Navegar)
   ========================================================= */

// Agregar al Carrito (Envía POST oculto)
function agregarAlCarrito(codigo) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'agregar_carrito.php';

    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'codigo';
    input.value = codigo;

    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}

// Cambiar entre Pestañas
function mostrarSeccion(idSeccion, elementoLink) {
    // Ocultar todas
    document.querySelectorAll('.seccion-contenido').forEach(s => s.classList.remove('activa'));
    
    // Mostrar la elegida
    const seccion = document.getElementById(idSeccion);
    if (seccion) seccion.classList.add('activa');

    // Actualizar estilo del menú
    document.querySelectorAll('nav a').forEach(link => link.classList.remove('activa'));
    if (elementoLink) elementoLink.classList.add('activa');
}

/* =========================================================
   3. EVENTOS AL CARGAR LA PÁGINA (DOM Ready)
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {

    const urlParams = new URLSearchParams(window.location.search);

    // A. LÓGICA DE INICIO DEL POS (Cargar TOP 10)
    if (typeof INVENTARIO_COMPLETO !== 'undefined' && document.getElementById('grid-productos')) {
        renderizarTarjetas(INVENTARIO_COMPLETO.slice(0, 10));
    }

    // B. MANTENER PESTAÑA ACTIVA SEGÚN URL
    if (urlParams.has('q') || urlParams.has('pagina') || urlParams.has('q_inv')) {
        const btnInv = document.querySelector('a[onclick*="sec-inventario"]');
        if(btnInv) mostrarSeccion('sec-inventario', btnInv);
    }
    
    if (urlParams.get('view') === 'historial' || urlParams.has('pagina_h')) {
        const btnHist = document.querySelector('a[onclick*="sec-historial"]');
        if(btnHist) mostrarSeccion('sec-historial', btnHist);
    }

    // C. DETECTAR ENTER EN EL BUSCADOR DEL POS
    const inputPos = document.getElementById('buscador-pos');
    if(inputPos) {
        inputPos.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const codigo = this.value;
                if(codigo) {
                    agregarAlCarrito(codigo);
                    this.value = '';
                }
            }
        });
        // Opcional: Enfocar
        // inputPos.focus(); 
    }

    // D. MENÚ DESPLEGABLE DE USUARIOS (Delegación)
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.menu-btn');
        const abierto = document.querySelector('.user-menu-container.active');

        if (btn) {
            const padre = btn.parentElement;
            if (abierto && abierto !== padre) abierto.classList.remove('active');
            padre.classList.toggle('active');
        } else {
            if (abierto && !e.target.closest('.user-menu-container')) {
                abierto.classList.remove('active');
            }
        }
    });

});