// =============================================
// resenas.js — Reseñas y calificaciones por producto
// =============================================

// Almacén de reseñas por producto (en memoria)
const resenasDB = {};

// Reseñas demo precargadas
const resenasDemo = {
    'Buzo Oversized Negro': [
        { nombre:'Carlos G.', estrellas:5, comentario:'Excelente calidad, la tela es muy suave y el corte queda perfecto.', fecha:'2024-03-15' },
        { nombre:'Ana M.',    estrellas:4, comentario:'Muy bonito, solo que tardó un poco en llegar. Lo recomiendo.', fecha:'2024-03-20' },
    ],
    'Jean Slim Azul': [
        { nombre:'Luis R.',   estrellas:5, comentario:'El mejor jean que he comprado, muy cómodo y de buena calidad.', fecha:'2024-04-01' },
    ],
    'Blazer Azul Marino': [
        { nombre:'Sofía T.',  estrellas:5, comentario:'Perfecto para el trabajo, muy elegante y bien confeccionado.', fecha:'2024-04-05' },
        { nombre:'Carlos G.', estrellas:4, comentario:'Buena calidad, el color es exactamente como en la foto.', fecha:'2024-04-08' },
        { nombre:'Ana M.',    estrellas:3, comentario:'Bonito pero la talla corre un poco grande.', fecha:'2024-04-10' },
    ],
    'Chaqueta Cuero Negro': [
        { nombre:'Luis R.',   estrellas:5, comentario:'Increíble chaqueta, el cuero es genuino y muy resistente.', fecha:'2024-04-12' },
    ],
};

// Inicializar con demos
Object.keys(resenasDemo).forEach(nombre => {
    resenasDB[nombre] = resenasDemo[nombre];
});

// ── Obtener reseñas de un producto ────────────────────────────
function getResenas(nombreProducto) {
    return resenasDB[nombreProducto] || [];
}

// ── Calcular promedio ─────────────────────────────────────────
function getPromedio(nombreProducto) {
    const lista = getResenas(nombreProducto);
    if (lista.length === 0) return 0;
    return lista.reduce((s, r) => s + r.estrellas, 0) / lista.length;
}

// ── Renderizar estrellas ──────────────────────────────────────
function renderEstrellas(promedio, size = 'text-sm') {
    let html = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= Math.floor(promedio)) {
            html += `<i class="fas fa-star text-amber-400 ${size}"></i>`;
        } else if (i - promedio < 1 && i - promedio > 0) {
            html += `<i class="fas fa-star-half-alt text-amber-400 ${size}"></i>`;
        } else {
            html += `<i class="far fa-star text-amber-300 ${size}"></i>`;
        }
    }
    return html;
}

// ── Renderizar sección de reseñas en el modal ─────────────────
function renderResenas(nombreProducto) {
    const lista    = getResenas(nombreProducto);
    const promedio = getPromedio(nombreProducto);
    const total    = lista.length;
    const contenedor = document.getElementById('resenas-contenedor');
    if (!contenedor) return;

    // Distribución de estrellas
    const dist = [5,4,3,2,1].map(n => ({
        n,
        count: lista.filter(r => r.estrellas === n).length,
        pct:   total > 0 ? Math.round(lista.filter(r => r.estrellas === n).length / total * 100) : 0
    }));

    contenedor.innerHTML = `
    <div class="border-t mt-6 pt-6">
        <h3 class="font-bold text-gray-800 mb-4 text-base">Reseñas y calificaciones</h3>

        ${total > 0 ? `
        <!-- Resumen -->
        <div class="flex gap-6 items-center mb-5 p-4 bg-[#fdf8f5] rounded-xl">
            <div class="text-center flex-shrink-0">
                <p class="text-5xl font-black text-[#4b3621]">${promedio.toFixed(1)}</p>
                <div class="flex justify-center my-1">${renderEstrellas(promedio)}</div>
                <p class="text-xs text-gray-400">${total} reseña${total !== 1 ? 's' : ''}</p>
            </div>
            <div class="flex-1 space-y-1.5">
                ${dist.map(d => `
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500 w-3">${d.n}</span>
                    <i class="fas fa-star text-amber-400 text-xs"></i>
                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                        <div class="bg-amber-400 h-2 rounded-full transition-all duration-500" style="width:${d.pct}%"></div>
                    </div>
                    <span class="text-xs text-gray-400 w-6">${d.count}</span>
                </div>`).join('')}
            </div>
        </div>

        <!-- Lista de reseñas -->
        <div class="space-y-3 mb-5 max-h-52 overflow-y-auto pr-1">
            ${lista.map(r => `
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 bg-[#e8d8c3] rounded-full flex items-center justify-center text-[#6b4f3a] font-bold text-xs">
                            ${r.nombre.charAt(0)}
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">${r.nombre}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        ${renderEstrellas(r.estrellas, 'text-xs')}
                        <span class="text-xs text-gray-400 ml-1">${r.fecha}</span>
                    </div>
                </div>
                <p class="text-gray-600 text-xs leading-relaxed pl-9">${r.comentario}</p>
            </div>`).join('')}
        </div>` : `
        <div class="text-center py-6 text-gray-400 mb-4">
            <i class="fas fa-star text-4xl text-gray-200 mb-2 block"></i>
            <p class="text-sm">Sé el primero en dejar una reseña</p>
        </div>`}

        <!-- Formulario nueva reseña -->
        <div class="border border-[#e8d8c3] rounded-xl p-4 bg-white">
            <h4 class="font-semibold text-gray-800 text-sm mb-3">
                <i class="fas fa-pen text-[#6b4f3a] mr-1"></i>Escribe tu reseña
            </h4>
            <div class="mb-3">
                <p class="text-xs text-gray-500 mb-1 font-medium">Tu calificación</p>
                <div class="flex gap-1" id="estrellas-input">
                    ${[1,2,3,4,5].map(n => `
                    <button type="button"
                        class="estrella-input text-2xl text-gray-300 hover:text-amber-400 transition-colors"
                        data-val="${n}"
                        onclick="seleccionarEstrella(${n}, '${nombreProducto.replace(/'/g,"\\'")}')">
                        <i class="fas fa-star"></i>
                    </button>`).join('')}
                </div>
                <p class="text-xs text-gray-400 mt-0.5" id="estrella-label">Selecciona una calificación</p>
            </div>
            <div class="mb-3">
                <input type="text" id="resena-nombre" class="input-field text-sm" placeholder="Tu nombre">
            </div>
            <div class="mb-3">
                <textarea id="resena-comentario" class="input-field text-sm resize-none" rows="2"
                    placeholder="Cuéntanos tu experiencia con este producto..."></textarea>
            </div>
            <p id="resena-error" class="text-red-500 text-xs mb-2 hidden"></p>
            <button onclick="enviarResena('${nombreProducto.replace(/'/g,"\\'")}', this)"
                class="w-full bg-[#4b3621] text-white py-2 rounded-xl text-sm font-semibold hover:bg-[#3b2512] transition-colors">
                <i class="fas fa-paper-plane mr-1"></i>Publicar reseña
            </button>
        </div>
    </div>`;
}

// ── Seleccionar estrellas interactivo ─────────────────────────
let estrellasSeleccionadas = 0;
const labelEstrellas = ['', 'Muy malo', 'Malo', 'Regular', 'Bueno', '¡Excelente!'];

function seleccionarEstrella(n, nombreProducto) {
    estrellasSeleccionadas = n;
    document.querySelectorAll('.estrella-input').forEach((btn, i) => {
        btn.style.color = i < n ? '#fbbf24' : '#d1d5db';
    });
    const label = document.getElementById('estrella-label');
    if (label) label.textContent = labelEstrellas[n];
}

// Hover en estrellas
document.addEventListener('mouseover', function(e) {
    const btn = e.target.closest('.estrella-input');
    if (!btn) return;
    const val = parseInt(btn.dataset.val);
    document.querySelectorAll('.estrella-input').forEach((b, i) => {
        b.style.color = i < val ? '#fbbf24' : '#d1d5db';
    });
});
document.addEventListener('mouseout', function(e) {
    if (!e.target.closest('#estrellas-input')) {
        document.querySelectorAll('.estrella-input').forEach((b, i) => {
            b.style.color = i < estrellasSeleccionadas ? '#fbbf24' : '#d1d5db';
        });
    }
});

// ── Enviar reseña ─────────────────────────────────────────────
function enviarResena(nombreProducto, btn) {
    const nombre     = document.getElementById('resena-nombre').value.trim();
    const comentario = document.getElementById('resena-comentario').value.trim();
    const error      = document.getElementById('resena-error');

    if (estrellasSeleccionadas === 0) {
        error.textContent = 'Selecciona una calificación con estrellas.';
        error.classList.remove('hidden'); return;
    }
    if (!nombre) {
        error.textContent = 'Ingresa tu nombre.';
        error.classList.remove('hidden'); return;
    }
    if (!comentario || comentario.length < 10) {
        error.textContent = 'Escribe un comentario de al menos 10 caracteres.';
        error.classList.remove('hidden'); return;
    }
    error.classList.add('hidden');

    // Guardar reseña
    if (!resenasDB[nombreProducto]) resenasDB[nombreProducto] = [];
    resenasDB[nombreProducto].unshift({
        nombre,
        estrellas: estrellasSeleccionadas,
        comentario,
        fecha: new Date().toISOString().slice(0, 10)
    });

    // Feedback visual
    btn.innerHTML = '<i class="fas fa-check mr-1"></i>¡Reseña publicada!';
    btn.classList.add('bg-green-600');
    btn.classList.remove('bg-[#4b3621]');
    estrellasSeleccionadas = 0;

    setTimeout(() => {
        renderResenas(nombreProducto);
        // Actualizar promedio en el modal
        const promedio = getPromedio(nombreProducto);
        const total    = getResenas(nombreProducto).length;
        const wrap = document.getElementById('detalle-rating-wrap');
        if (wrap) {
            wrap.innerHTML = renderEstrellas(promedio, 'text-xs') +
                `<span class="text-xs text-gray-500 ml-1">${promedio.toFixed(1)} (${total})</span>`;
        }
    }, 800);
}
