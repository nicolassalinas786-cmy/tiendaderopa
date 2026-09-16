// =============================================
// chatia.js — Asistente IA Sara — Salinas Original
// =============================================

let chatAbierto = false;
let escribiendo = false;

// ── Base de conocimiento ──────────────────────────────────────
const conocimiento = [
    { tags:['envio','envío','despacho','llega','demora','tiempo','entrega','días','dias'],
      resp: '🚚 Hacemos envíos a todo el país. El tiempo de entrega es de **2 a 5 días hábiles**. Los pedidos se despachan el mismo día si compras antes de las 2pm.' },

    { tags:['gratis','free','costo envio','costo envío','cobran envio'],
      resp: '🎉 ¡El envío es **gratis** en compras superiores a $1.000.000! Para pedidos menores aplica un costo según tu ciudad.' },

    { tags:['devolucion','devolución','devolver','cambio','cambiar','reembolso'],
      resp: '↩️ Tienes **30 días** desde la entrega para solicitar devolución o cambio. Ve a la sección **Devoluciones** en el menú para hacer tu solicitud.' },

    { tags:['talla','tallas','medida','medidas','xs','s','m','l','xl','xxl'],
      resp: '📏 Manejamos tallas **XS, S, M, L, XL y XXL**. Si estás entre dos tallas, te recomendamos pedir la más grande.' },

    { tags:['pago','pagar','metodo','método','nequi','bancolombia','transferencia'],
      resp: '💳 Aceptamos **Nequi** y **Bancolombia**. Al finalizar tu compra puedes elegir el método. El pago es 100% seguro.' },

    { tags:['productos','catalogo','catálogo','ropa','coleccion','que venden','tienen'],
      resp: '👕 Tenemos **buzos, camisas, chaquetas, pantalones y accesorios**. También sección de **nuevos** y **promociones**. ¡Explora el catálogo!' },

    { tags:['precio','precios','cuanto','cuánto','vale','valor'],
      resp: '💰 Nuestros precios van desde **$39.900** en accesorios hasta **$289.900** en chaquetas de cuero. Revisa **Promociones** para los mejores descuentos.' },

    { tags:['descuento','oferta','ofertas','promo','promocion','rebaja','sale'],
      resp: '🏷️ En la sección **Promociones** encuentras productos con hasta **-38% de descuento**. ¡Aprovéchalos!' },

    { tags:['cuenta','registro','registrar','registrarme','crear cuenta'],
      resp: '👤 Haz clic en **"Registrarse"** en la parte superior y completa los 3 pasos. Solo necesitas nombre, correo y dirección.' },

    { tags:['login','iniciar sesion','contraseña','olvide','no puedo entrar'],
      resp: '🔐 Haz clic en **"Ingresar"** en el menú. Si olvidaste tu contraseña, contáctanos y te ayudamos a recuperarla.' },

    { tags:['carrito','agregar','comprar','como compro'],
      resp: '🛒 Para comprar: 1) Elige el producto, 2) Selecciona la talla, 3) Clic en **"Agregar al carrito"**, 4) **"Finalizar compra"**.' },

    { tags:['favorito','favoritos','guardar','wishlist'],
      resp: '❤️ Haz clic en el **corazón** de cualquier producto para guardarlo. Los encuentras en **"Favoritos"** del menú.' },

    { tags:['historial','mis compras','pedidos','mis pedidos','orden'],
      resp: '📦 Haz clic en el ícono 📦 del menú (cuando estés logueado) para ver todas tus compras y su estado.' },

    { tags:['calidad','material','tela','algodon','duradero'],
      resp: '✨ Usamos telas premium: algodón 100%, cuero genuino y materiales seleccionados. Cada prenda pasa control de calidad.' },

    { tags:['contacto','soporte','ayuda','problema','queja'],
      resp: '📞 Puedes usar el formulario de **Devoluciones** en el menú. Respondemos en menos de **24 horas hábiles**.' },

    { tags:['horario','hora','atienden','cuando'],
      resp: '🕐 Atendemos **lunes a sábado de 8am a 6pm**. Pedidos fuera de horario se procesan el siguiente día hábil.' },

    { tags:['hola','buenas','buenos','hey','hi','saludos','buen dia'],
      resp: '👋 ¡Hola! Soy **Sara**, tu asistente de Salinas Original. ¿En qué te puedo ayudar hoy?' },

    { tags:['gracias','thank','perfecto','excelente','genial','listo'],
      resp: '😊 ¡Con gusto! Si necesitas algo más, aquí estaré. ¡Que disfrutes tu compra! 🛍️' },

    { tags:['quien eres','eres ia','eres bot','como te llamas'],
      resp: '🤖 Soy **Sara**, la asistente virtual de Salinas Original. Respondo al instante sobre la tienda. ¡Pregúntame lo que necesites!' },
];

// ── Respuestas contextuales según sección activa ──────────────
function respuestaContextual(msg) {
    const norm = msg.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

    // Contexto: Mis Pedidos
    if (norm.includes('pedido') || norm.includes('compra') || norm.includes('orden') || norm.includes('estado')) {
        const historial = JSON.parse(localStorage.getItem('salinas_historial') || '[]');
        if (historial.length === 0) {
            return '📦 Aún no tienes pedidos registrados. Cuando realices tu primera compra aparecerá aquí con su estado en tiempo real.';
        }
        const ultimo = historial[0];
        const items  = ultimo.items.map(i => `• ${i.nombre} x${i.cantidad}`).join('\n');
        return `📦 Tu último pedido es:\n\n**${ultimo.id}**\nFecha: ${ultimo.fecha}\nEstado: **${ultimo.estado}**\nTotal: $${Number(ultimo.total).toLocaleString('es-CO')}\n\nProductos:\n${items}\n\nPuedes ver todos tus pedidos haciendo clic en el ícono 📦 del menú.`;
    }

    // Contexto: Carrito
    if (norm.includes('carrito') || norm.includes('que tengo') || norm.includes('cuanto llevo')) {
        if (typeof carrito !== 'undefined' && carrito.length > 0) {
            const total = carrito.reduce((s, i) => s + i.precio * i.cantidad, 0);
            const items = carrito.map(i => `• ${i.nombre} x${i.cantidad} — $${Number(i.precio * i.cantidad).toLocaleString('es-CO')}`).join('\n');
            return `🛒 Tienes **${carrito.length} producto(s)** en tu carrito:\n\n${items}\n\n**Total: $${Number(total).toLocaleString('es-CO')}**\n\n¿Quieres finalizar la compra?`;
        }
        return '🛒 Tu carrito está vacío. ¡Explora el catálogo y agrega lo que te guste!';
    }

    // Contexto: Favoritos
    if (norm.includes('favorito') || norm.includes('guardado')) {
        if (typeof favoritosSet !== 'undefined' && favoritosSet.size > 0) {
            const lista = [...favoritosSet].map(n => `• ${n}`).join('\n');
            return `❤️ Tienes **${favoritosSet.size} producto(s)** en favoritos:\n\n${lista}\n\nPuedes verlos en la sección **"Favoritos"** del menú.`;
        }
        return '❤️ No tienes favoritos guardados aún. Haz clic en el corazón de cualquier producto para guardarlo.';
    }

    // Contexto: Usuario logueado
    if (norm.includes('mi cuenta') || norm.includes('quien soy') || norm.includes('mi nombre') || norm.includes('logueado')) {
        const sesion = sessionStorage.getItem('salinas_usuario');
        if (sesion) {
            const u = JSON.parse(sesion);
            return `👤 Estás logueado como **${u.nombre}** (${u.rol === 'admin' ? 'Administrador' : 'Cliente'}).\n\nPuedes ver tus pedidos con el ícono 📦 del menú.`;
        }
        return '👤 No has iniciado sesión. Haz clic en **"Ingresar"** para acceder a tu cuenta.';
    }

    return null; // No hay respuesta contextual, usar base de conocimiento
}

// ── Buscar respuesta ──────────────────────────────────────────
function buscarRespuesta(mensaje) {
    // 1. Intentar respuesta contextual primero
    const ctx = respuestaContextual(mensaje);
    if (ctx) return ctx;

    // 2. Buscar en base de conocimiento
    const msg = mensaje.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    for (const item of conocimiento) {
        if (item.tags.some(tag => msg.includes(tag))) {
            return item.resp;
        }
    }

    return '🤔 No estoy segura de entender tu pregunta. Puedo ayudarte con **pedidos, carrito, tallas, pagos, envíos y devoluciones**. ¿Sobre qué tienes dudas?';
}

// ── Formatear markdown básico ─────────────────────────────────
function formatearMensaje(texto) {
    return texto
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\n/g, '<br>');
}

// ── Abrir chat (solo al hacer clic) ──────────────────────────
function abrirChat() {
    chatAbierto = true;
    const panel = document.getElementById('chat-panel');
    panel.classList.remove('hidden');
    panel.setAttribute('style', 'width:320px;height:460px;display:flex;flex-direction:column;');
    document.getElementById('chat-badge').style.display = 'none';
    setTimeout(() => document.getElementById('chat-input').focus(), 100);
}

// ── Cerrar chat ───────────────────────────────────────────────
function cerrarChat() {
    chatAbierto = false;
    const panel = document.getElementById('chat-panel');
    panel.classList.add('hidden');
    panel.setAttribute('style', 'width:320px;height:460px;display:none !important;');
}

function toggleChat() {
    chatAbierto ? cerrarChat() : abrirChat();
}

// ── Agregar mensaje al chat ───────────────────────────────────
function agregarMensaje(texto, tipo) {
    const lista = document.getElementById('chat-mensajes');
    const div   = document.createElement('div');
    div.className = tipo === 'usuario' ? 'flex justify-end' : 'flex justify-start items-end gap-2';

    if (tipo === 'bot') {
        div.innerHTML = `
            <div class="w-7 h-7 rounded-full bg-[#4b3621] flex items-center justify-center flex-shrink-0 mb-1">
                <span class="text-white text-xs font-bold">S</span>
            </div>
            <div class="bg-white border border-gray-100 text-gray-800 text-sm px-4 py-2.5 rounded-2xl rounded-bl-sm shadow-sm leading-relaxed" style="max-width:80%">
                ${formatearMensaje(texto)}
            </div>`;
    } else {
        div.innerHTML = `
            <div class="bg-[#4b3621] text-white text-sm px-4 py-2.5 rounded-2xl rounded-br-sm leading-relaxed" style="max-width:80%">
                ${formatearMensaje(texto)}
            </div>`;
    }

    lista.appendChild(div);
    lista.scrollTop = lista.scrollHeight;
}

// ── Indicador "escribiendo..." ────────────────────────────────
function mostrarEscribiendo() {
    const lista = document.getElementById('chat-mensajes');
    const div   = document.createElement('div');
    div.id        = 'typing-indicator';
    div.className = 'flex justify-start items-end gap-2';
    div.innerHTML = `
        <div class="w-7 h-7 rounded-full bg-[#4b3621] flex items-center justify-center flex-shrink-0">
            <span class="text-white text-xs font-bold">S</span>
        </div>
        <div class="bg-white border border-gray-100 px-4 py-3 rounded-2xl rounded-bl-sm shadow-sm">
            <div class="flex gap-1 items-center">
                <div class="w-2 h-2 bg-gray-400 rounded-full typing-dot"></div>
                <div class="w-2 h-2 bg-gray-400 rounded-full typing-dot" style="animation-delay:0.2s"></div>
                <div class="w-2 h-2 bg-gray-400 rounded-full typing-dot" style="animation-delay:0.4s"></div>
            </div>
        </div>`;
    lista.appendChild(div);
    lista.scrollTop = lista.scrollHeight;
}

function quitarEscribiendo() {
    const el = document.getElementById('typing-indicator');
    if (el) el.remove();
}

// ── Enviar mensaje ────────────────────────────────────────────
function enviarMensajeChat() {
    const input = document.getElementById('chat-input');
    const texto = input.value.trim();
    if (!texto || escribiendo) return;

    input.value = '';
    agregarMensaje(texto, 'usuario');

    escribiendo = true;
    mostrarEscribiendo();

    const delay = 400 + Math.random() * 500;
    setTimeout(() => {
        quitarEscribiendo();
        const respuesta = buscarRespuesta(texto);
        agregarMensaje(respuesta, 'bot');
        escribiendo = false;
    }, delay);
}

// ── Sugerencias rápidas ───────────────────────────────────────
function preguntaRapida(texto) {
    if (!chatAbierto) abrirChat();
    document.getElementById('chat-input').value = texto;
    enviarMensajeChat();
}

// ── Enter para enviar ─────────────────────────────────────────
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && chatAbierto && document.activeElement.id === 'chat-input') {
        enviarMensajeChat();
    }
});
