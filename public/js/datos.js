// =============================================
// datos.js — Variables globales y datos del sistema
// Precios en pesos colombianos (COP)
// =============================================

let usuarioActual = null;
let rolSeleccionado = 'cliente';
let editandoIdx = null;

let catalogoProductos = [

  // ── BUZOS ──────────────────────────────────────────────────
  {
    nombre:'Buzo Oversized Negro', precio:89900, categoria:'buzos', stock:15,
    img:'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=500&q=80',
    badge:'new', desc:'Buzo oversized en algodón premium. Corte relajado ideal para el día a día.'
  },
  {
    nombre:'Hoodie Gris Jaspeado', precio:79900, categoria:'buzos', stock:20,
    img:'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=500&q=80',
    desc:'Hoodie clásico en tela jaspeada suave. Perfecto para climas fríos.'
  },
  {
    nombre:'Buzo Zip Café', precio:99900, categoria:'buzos', stock:8,
    img:'https://images.unsplash.com/photo-1509942774463-acf339cf87d5?w=500&q=80',
    desc:'Buzo con cierre frontal en tono café. Estilo casual con acabado premium.'
  },
  {
    nombre:'Hoodie Blanco Básico', precio:74900, categoria:'buzos', stock:18,
    img:'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500&q=80',
    desc:'Hoodie blanco esencial, tela suave y cómoda para uso diario.'
  },
  {
    nombre:'Buzo Tie Dye Azul', precio:84900, categoria:'buzos', stock:10,
    img:'https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?w=500&q=80',
    desc:'Buzo con estampado tie dye en tonos azules. Tendencia urbana.'
  },
  {
    nombre:'Hoodie Verde Oliva', precio:82900, categoria:'buzos', stock:12,
    img:'https://images.unsplash.com/photo-1564557287817-3785e38ec1f5?w=500&q=80',
    desc:'Hoodie en verde oliva, tono neutro que combina con todo.'
  },

  // ── CAMISAS ────────────────────────────────────────────────
  {
    nombre:'Camisa Oxford Blanca', precio:89900, categoria:'camisas', stock:25,
    img:'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500&q=80',
    desc:'Camisa Oxford en algodón 100%. Corte moderno para ocasiones formales.'
  },
  {
    nombre:'Camisa Rayas Azul', precio:79900, categoria:'camisas', stock:18,
    img:'https://images.unsplash.com/photo-1620012253295-c15cc3e65df4?w=500&q=80',
    desc:'Camisa a rayas azules de corte slim. Elegante y versátil.'
  },
  {
    nombre:'Camisa Slim Negra', precio:85900, categoria:'camisas', stock:12,
    img:'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=500&q=80',
    desc:'Camisa slim fit negra, ideal para looks formales o casuales.'
  },
  {
    nombre:'Camisa Lino Beige', precio:92900, categoria:'camisas', stock:14,
    img:'https://images.unsplash.com/photo-1607345366928-199ea26cfe3e?w=500&q=80',
    desc:'Camisa de lino beige, fresca y ligera para días cálidos.'
  },
  {
    nombre:'Camisa Cuadros Roja', precio:75900, categoria:'camisas', stock:16,
    img:'https://images.unsplash.com/photo-1589310243389-96a5483213a8?w=500&q=80',
    desc:'Camisa de cuadros en tonos rojos. Estilo casual con carácter.'
  },
  {
    nombre:'Camisa Denim Azul', precio:98900, categoria:'camisas', stock:9,
    img:'https://images.unsplash.com/photo-1563630423918-b58f07336ac5?w=500&q=80',
    desc:'Camisa en tela denim azul. Resistente y con estilo urbano.'
  },

  // ── CHAQUETAS ──────────────────────────────────────────────
  {
    nombre:'Chaqueta Cuero Negro', precio:289900, categoria:'chaquetas', stock:5,
    img:'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500&q=80',
    desc:'Chaqueta de cuero genuino con acabados premium. Icónica y duradera.'
  },
  {
    nombre:'Blazer Azul Marino', precio:189900, categoria:'chaquetas', stock:10,
    img:'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=500&q=80',
    desc:'Blazer azul marino de corte estructurado. Perfecto para looks formales.'
  },
  {
    nombre:'Chaqueta Bomber Kaki', precio:199900, categoria:'chaquetas', stock:7,
    img:'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&q=80',
    desc:'Chaqueta bomber estilo militar en kaki. Versátil y cómoda.'
  },
  {
    nombre:'Chaqueta Denim Azul', precio:159900, categoria:'chaquetas', stock:8,
    img:'https://images.unsplash.com/photo-1548126032-079a0fb0099d?w=500&q=80',
    badge:'new', desc:'Chaqueta denim clásica en azul medio. Atemporal y resistente.'
  },
  {
    nombre:'Blazer Gris Slim', precio:195900, categoria:'chaquetas', stock:6,
    img:'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=500&q=80',
    desc:'Blazer gris de corte slim. Elegancia moderna para cualquier ocasión.'
  },
  {
    nombre:'Chaqueta Puffer Negra', precio:229900, categoria:'chaquetas', stock:4,
    img:'https://images.unsplash.com/photo-1608063615781-e2ef8c73d114?w=500&q=80',
    desc:'Chaqueta puffer negra ultraligera. Máximo abrigo con mínimo peso.'
  },

  // ── PANTALONES ─────────────────────────────────────────────
  {
    nombre:'Jean Slim Azul', precio:89900, categoria:'pantalones', stock:22,
    img:'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=500&q=80',
    desc:'Jean de corte slim en denim de alta calidad. Cómodo y duradero.'
  },
  {
    nombre:'Pantalón Chino Beige', precio:79900, categoria:'pantalones', stock:16,
    img:'https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=500&q=80',
    desc:'Pantalón chino en tela liviana. Ideal para el día a día.'
  },
  {
    nombre:'Pantalón Formal Negro', precio:109900, categoria:'pantalones', stock:9,
    img:'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500&q=80',
    desc:'Pantalón de corte recto para ocasiones formales. Elegante y cómodo.'
  },
  {
    nombre:'Jean Skinny Oscuro', precio:94900, categoria:'pantalones', stock:13,
    img:'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500&q=80',
    desc:'Jean skinny en denim oscuro. Silueta definida y moderna.'
  },
  {
    nombre:'Pantalón Cargo Verde', precio:99900, categoria:'pantalones', stock:11,
    img:'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=500&q=80',
    desc:'Pantalón cargo en verde oliva con bolsillos laterales. Estilo urbano.'
  },
  {
    nombre:'Jean Wide Leg Azul', precio:104900, categoria:'pantalones', stock:7,
    img:'https://images.unsplash.com/photo-1604176354204-9268737828e4?w=500&q=80',
    badge:'new', desc:'Jean de pierna ancha en azul claro. Tendencia actual con máxima comodidad.'
  },

  // ── ACCESORIOS ─────────────────────────────────────────────
  {
    nombre:'Mochila Urban Negro', precio:129900, categoria:'accesorios', stock:14,
    img:'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80',
    desc:'Mochila urbana con compartimentos organizadores. Resistente y funcional.'
  },
  {
    nombre:'Reloj Clásico Dorado', precio:219900, categoria:'accesorios', stock:6,
    img:'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=500&q=80',
    desc:'Reloj clásico con correa de cuero y esfera dorada. Elegancia atemporal.'
  },
  {
    nombre:'Cinturón Cuero Marrón', precio:49900, categoria:'accesorios', stock:30,
    img:'https://images.unsplash.com/photo-1624222247344-550fb60583dc?w=500&q=80',
    desc:'Cinturón de cuero genuino marrón. Resistente y elegante.'
  },
  {
    nombre:'Gorra Negra Básica', precio:39900, categoria:'accesorios', stock:25,
    img:'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=500&q=80',
    desc:'Gorra negra de algodón con visera curva. Complemento casual esencial.'
  },
  {
    nombre:'Bufanda Gris Lana', precio:59900, categoria:'accesorios', stock:18,
    img:'https://images.unsplash.com/photo-1520903920243-00d872a2d1c9?w=500&q=80',
    desc:'Bufanda de lana gris suave. Abriga con estilo en días fríos.'
  },
  {
    nombre:'Gafas Sol Café', precio:94900, categoria:'accesorios', stock:12,
    img:'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=500&q=80',
    desc:'Gafas de sol con montura café y lentes polarizados. Protección y estilo.'
  },
  {
    nombre:'Bolso Cuero Camel', precio:149900, categoria:'accesorios', stock:8,
    img:'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500&q=80',
    desc:'Bolso de cuero en tono camel. Espacioso y sofisticado.'
  },

  // ── NUEVOS ─────────────────────────────────────────────────
  {
    nombre:'Camisa Lino Blanco', precio:95900, categoria:'nuevos', stock:11,
    img:'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500&q=80',
    badge:'new', desc:'Camisa de lino blanco, fresca y ligera. Nueva incorporación.'
  },
  {
    nombre:'Buzo Premium Blanco', precio:104900, categoria:'nuevos', stock:13,
    img:'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500&q=80',
    badge:'new', desc:'Buzo premium en blanco puro. Calidad superior, recién llegado.'
  },
  {
    nombre:'Pantalón Jogger Gris', precio:84900, categoria:'nuevos', stock:15,
    img:'https://images.unsplash.com/photo-1552902865-b72c031ac5ea?w=500&q=80',
    badge:'new', desc:'Pantalón jogger en gris jaspeado. Comodidad y estilo deportivo.'
  },
  {
    nombre:'Polo Piqué Blanco', precio:69900, categoria:'nuevos', stock:20,
    img:'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=500&q=80',
    badge:'new', desc:'Polo de piqué blanco clásico. Elegancia casual recién llegada.'
  },
  {
    nombre:'Chaqueta Corduroy Café', precio:169900, categoria:'nuevos', stock:6,
    img:'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&q=80',
    badge:'new', desc:'Chaqueta de corduroy en café. Textura única y estilo retro moderno.'
  },

  // ── PROMOCIONES ────────────────────────────────────────────
  {
    nombre:'Hoodie Classic', precio:54900, precioAntes:79900, categoria:'promociones', stock:20,
    img:'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=500&q=80',
    badge:'sale', descuento:'-31%', desc:'Hoodie clásico en oferta por tiempo limitado.'
  },
  {
    nombre:'Camisa Cuadros', precio:55900, precioAntes:89900, categoria:'promociones', stock:18,
    img:'https://images.unsplash.com/photo-1589310243389-96a5483213a8?w=500&q=80',
    badge:'sale', descuento:'-38%', desc:'Camisa de cuadros en oferta especial.'
  },
  {
    nombre:'Jean Clásico', precio:64900, precioAntes:94900, categoria:'promociones', stock:15,
    img:'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500&q=80',
    badge:'sale', descuento:'-32%', desc:'Jean clásico con descuento exclusivo.'
  },
  {
    nombre:'Chaqueta Bomber Oferta', precio:139900, precioAntes:199900, categoria:'promociones', stock:5,
    img:'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&q=80',
    badge:'sale', descuento:'-30%', desc:'Chaqueta bomber kaki con descuento especial de temporada.'
  },
  {
    nombre:'Pantalón Chino Oferta', precio:54900, precioAntes:79900, categoria:'promociones', stock:10,
    img:'https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=500&q=80',
    badge:'sale', descuento:'-31%', desc:'Pantalón chino beige en liquidación de temporada.'
  },
  {
    nombre:'Reloj Plateado', precio:154900, precioAntes:219900, categoria:'promociones', stock:4,
    img:'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=500&q=80',
    badge:'sale', descuento:'-29%', desc:'Reloj plateado clásico con descuento especial.'
  },
];

let usuariosRegistrados = [
  { nombre:'Carlos García',   correo:'carlos@demo.com', telefono:'+57 300 111 2222', ciudad:'Bogotá',       fecha:'2024-01-15', rol:'cliente' },
  { nombre:'Ana Martínez',    correo:'ana@demo.com',    telefono:'+57 310 333 4444', ciudad:'Medellín',     fecha:'2024-02-20', rol:'cliente' },
  { nombre:'Luis Rodríguez',  correo:'luis@demo.com',   telefono:'+57 320 555 6666', ciudad:'Cali',         fecha:'2024-03-10', rol:'cliente' },
  { nombre:'Sofía Torres',    correo:'sofia@demo.com',  telefono:'+57 315 777 8888', ciudad:'Barranquilla', fecha:'2024-03-25', rol:'cliente' },
];

let pedidosData = [
  { id:'#0001', cliente:'Carlos García',  fecha:'2024-04-01', productos:'Buzo Oversized + Jean Slim',  total:'$264.800', estado:'entregado'  },
  { id:'#0002', cliente:'Ana Martínez',   fecha:'2024-04-03', productos:'Blazer Azul Marino',          total:'$189.900', estado:'en camino'  },
  { id:'#0003', cliente:'Luis Rodríguez', fecha:'2024-04-05', productos:'Camisa Oxford + Cinturón',    total:'$139.800', estado:'pendiente'  },
  { id:'#0004', cliente:'Sofía Torres',   fecha:'2024-04-07', productos:'Hoodie Gris + Pantalón',      total:'$159.800', estado:'procesando' },
  { id:'#0005', cliente:'Carlos García',  fecha:'2024-04-08', productos:'Reloj Clásico Dorado',        total:'$219.900', estado:'entregado'  },
  { id:'#0006', cliente:'Ana Martínez',   fecha:'2024-04-10', productos:'Chaqueta Bomber Kaki',        total:'$199.900', estado:'pendiente'  },
  { id:'#0007', cliente:'Luis Rodríguez', fecha:'2024-04-11', productos:'Buzo Zip Café + Jean',        total:'$189.800', estado:'en camino'  },
  { id:'#0008', cliente:'Sofía Torres',   fecha:'2024-04-12', productos:'Camisa Lino + Accesorios',    total:'$145.800', estado:'procesando' },
];

const iconosCat   = { buzos:'fa-tshirt', camisas:'fa-tshirt', chaquetas:'fa-vest', pantalones:'fa-ruler-vertical', accesorios:'fa-watch', nuevos:'fa-star', promociones:'fa-tag' };
const coloresCat  = { buzos:'#e8d8c3', camisas:'#dbeafe', chaquetas:'#fce7f3', pantalones:'#d1fae5', accesorios:'#fef3c7', nuevos:'#dcfce7', promociones:'#fee2e2' };
const estadoColors = { entregado:'bg-green-100 text-green-700', 'en camino':'bg-blue-100 text-blue-700', pendiente:'bg-amber-100 text-amber-700', procesando:'bg-purple-100 text-purple-700' };
