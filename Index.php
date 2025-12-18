<?php
// index.php
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>LavaFeliz - Sistema</title>
<style>
:root{
  --bg:#fbe1ec;
  --panel:#fff;
  --accent:#ffb7d5;
  --dark:#6b3a4a;
  --orange:#ff9a2e;
  --blue:#7adfff;
}
*{box-sizing:border-box}
body{margin:0;font-family:Arial;background:var(--bg);display:flex;min-height:100vh;}
.sidebar{
  width:220px;height:100vh;position:fixed;padding-top:20px;
  background:linear-gradient(180deg,#f8d6e5,#f7c6dd);color:var(--dark);border-right:2px solid #f3b8d2;
}
.sidebar h2{text-align:center;margin:6px 0;font-size:20px}
.sidebar nav{margin-top:12px;display:flex;flex-direction:column;gap:6px;padding:0 8px}
.sidebar button{background:transparent;border:none;color:var(--dark);padding:10px;border-radius:8px;text-align:left;font-weight:600;cursor:pointer}
.sidebar button:hover{background:rgba(255,255,255,0.5);backdrop-filter:blur(3px)}
.content{margin-left:240px;padding:18px;width:calc(100% - 260px)}
.top-bar{display:flex;align-items:center;gap:12px;justify-content:space-between}
.btn{background:var(--accent);color:var(--dark);border:none;padding:10px 12px;border-radius:10px;cursor:pointer;font-weight:700}
.carousel{margin:16px auto;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.12);overflow:hidden;max-width:900px;height:320px;background:#ddd;display:flex;align-items:center;justify-content:center;position:relative}
.carousel img{width:100%;height:100%;object-fit:cover}
.carousel-btn{position:absolute;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.35);color:#fff;border:none;padding:10px 14px;border-radius:50%;cursor:pointer}
.prev{left:14px}.next{right:14px}
.three{display:flex;gap:16px;margin-top:18px}
.box{flex:1;background:var(--panel);padding:14px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.06)}
.form-box{background:var(--panel);padding:16px;border-radius:10px;margin-top:14px;display:none}
input,select,textarea{width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;margin-top:8px}
.subtitle{font-weight:700;margin-top:10px;background:#f3f0f3;padding:8px;border-radius:8px}
.pedido-item{background:var(--panel);padding:12px;border-radius:8px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;gap:12px}
.estado-pill{padding:6px 10px;border-radius:8px;font-weight:700}
.estado-pendiente{background:var(--orange);color:#000}
.estado-entregado{background:var(--blue);color:#033}
.small-btn{padding:8px 10px;border-radius:8px;border:none;cursor:pointer}
.btn-delete{background:#ff6b6b;color:#fff}
.hidden{display:none}
#order-list{margin-top:12px}
.filter-bar{margin-top:6px;margin-bottom:10px}
.modal{position:fixed;inset:0;background:rgba(0,0,0,0.45);display:flex;align-items:center;justify-content:center;display:none}
.modal .card{background:#fff;padding:18px;border-radius:10px;width:320px}
</style>
</head>
<body>

<div class="sidebar">
  <h2>LavaFeliz</h2>
  <nav>
    <button onclick="mostrar('inicio')">Inicio</button>
    <button onclick="mostrar('confianza')">Confianza</button>
    <button onclick="mostrar('pedidos')">Pedidos</button>
    <button onclick="mostrar('pago')">Formas de pago</button>
    <button onclick="mostrar('contacto')">Contacto</button>
  </nav>
</div>

<div class="content">
  <!-- TOP -->
  <div class="top-bar">
    <div style="display:flex;gap:12px;align-items:center">
      <button class="btn" onclick="toggleForm()">Nuevo Pedido</button>
      <div style="font-weight:700">Hola, LavaFeliz</div>
    </div>
    <div id="fechaHora" style="font-weight:700"></div>
  </div>

  <!-- INICIO -->
  <div id="pageInicio">
    <div class="carousel" id="carousel">
      <div class="carousel-track" style="display:flex;width: 350%;">
        <img src="Lavanderia2.jpg" />
        <img src="R.jpg" />
        <img src="img/secado.jpeg" />
      </div>
      <button class="carousel-btn prev" onclick="prevSlide()">❮</button>
      <button class="carousel-btn next" onclick="nextSlide()">❯</button>
    </div>

    <div class="three">
      <div class="box">
        <h3>Estado de servicios</h3>
        <p>Total registrados: <span id="contador">0</span></p>
      </div>
      <div class="box">
        <h3>Beneficios</h3>
        <p>Lavado profesional, control de calidad y entrega puntual.</p>
      </div>
      <div class="box">
        <h3>Servicios</h3>
        <ul>
          <li>Lavado por kilo</li>
          <li>Planchado</li>
          <li>Lavado de cobijas</li>
        </ul>
      </div>
    </div>

    <!-- Formulario (muestra/oculta con Nuevo Pedido) -->
    <div id="formPedido" class="form-box">
      <h3>Nuevo Pedido</h3>
      <form id="pedidoForm" onsubmit="guardarPedidoBD(event)">
        <label>Nombre Completo</label>
        <input id="nombre" name="nombre" type="text" required />

        <label>Teléfono</label>
        <input id="telefono" name="telefono" type="text" maxlength="10" required
          oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)" />

        <label>Fecha y Hora del Pedido</label>
        <input id="fechaPedido" name="fechaPedido" type="datetime-local" readonly />

        <label>Fecha de Entrega</label>
        <input id="fechaEntrega" name="fechaEntrega" type="date" required />

        <label>Tipo de Servicio</label>
        <select id="tipoServicio" name="tipoServicio" required>
          <option value="" selected disabled>Seleccionar</option>
          <option>Lavado por kilo</option>
          <option>Planchado</option>
          <option>Lavado cobija</option>
          <option>Cobertor/Edredón</option>
          <option>Secado</option>
          <option>Tintorería</option>
        </select>

      <!--Aqui va el nuevo de modo de entrega-->
      <label>Modo de entrega</label>
      <select id="modoEntrega" name="modoEntrega" required>
        <option value="">-- Selecciona --</option>
        <option value="En tienda">En tienda (entrega en mostrador)</option>
        <option value="A domicilio">Servicio a domicilio</option>
        <option value="Recoleccion programada">Recolección y entrega programada</option>
      </select>


        <div class="subtitle">Cobijas</div>
        <select id="tipoCobija" name="tipoCobija">
          <option value="" selected disabled>Seleccionar tipo</option>
          <option value="Infantil|25">Infantil - $25</option>
          <option value="Individual|40">Individual - $40</option>
          <option value="Matrimonial|80">Matrimonial - $80</option>
        </select>
        <input id="cantCobijas" name="cantCobijas" type="number" min="0" placeholder="Cantidad" />

        <div class="subtitle">Edredones / Cobertores</div>
        <select id="tipoEdredon" name="tipoEdredon">
          <option value="" selected disabled>Seleccionar tipo</option>
          <option value="Individual|50">Individual - $50</option>
          <option value="Matrimonial|90">Matrimonial - $90</option>
          <option value="King|120">King Size - $120</option>
        </select>
        <input id="cantEdredon" name="cantEdredon" type="number" min="0" placeholder="Cantidad" />

        <div class="subtitle">Planchado</div>
        <p>Planchado por prenda - $12.00 c/u</p>
        <input id="cantPrendas" name="cantPrendas" type="number" min="0" placeholder="Cantidad de prendas" />

        <div class="subtitle">Resumen de Tarifas</div>
        <<label>Precio por kilo:$16.00</label>
<input id="kilos" name="kilos" type="number" min="0" placeholder="Kilos" oninput="recalcularTotal()" />

<label>Total a pagar ($)</label>
<input id="np-total" name="total" type="number" min="0" step="0.01" value="0" readonly>

<p>Total por kilos: $<span id="totalKilos">0.00</span></p>
        <script>
const PRICE_PER_KILO = 16.00; // precio por kilo

function recalcularTotal() {
    // Obtener cantidad de kilos
    const kilos = parseFloat(document.getElementById('kilos').value) || 0;

    // Calcular total por kilos
    const total = kilos * PRICE_PER_KILO;

    // Mostrar en el span
    document.getElementById('totalKilos').textContent = total.toFixed(2);

    // Actualizar input np-total (para enviar al servidor)
    document.getElementById('np-total').value = total.toFixed(2);
}



        </script>

        <label>¿En qué llegó?</label>
        <select id="llegoEn" name="llegoEn">
          <option value="" selected disabled>Seleccionar</option>
          <option>Bolsa negra</option>
          <option>Mochila</option>
          <option>Caja</option>
          <option>Costal</option>
        </select>

        <label>Detalles</label>
        <textarea id="detalles" name="detalles" rows="3"></textarea>

        <div style="display:flex;gap:10px;margin-top:10px">
          <button type="submit" class="btn">Guardar Pedido</button>
          <button type="button" class="btn" style="background:#777;color:#fff" onclick="cancelarForm()">Cancelar</button>
        </div>
      </form>
    </div>
    <script>
function guardarPedidoBD(e) {
    e.preventDefault();
    const form = document.getElementById('pedidoForm');
    const datos = new FormData(form); // incluye np-total automáticamente

    fetch("guardarPedido.php", { method: "POST", body: datos })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                alert("Pedido guardado correctamente");
                form.reset();
                document.getElementById('totalKilos').textContent = '0.00';
                cargarPedidos(); // refresca la sección de pedidos
            } else {
                alert("Error: " + data.error);
            }
        });
}

</script>


  </div>

  <!-- CONFIANZA -->
   <section id="pageConfianza" class="screen" style="display:none">
        <h2>Tarifario</h2>
        <div class="cards">
          <div class="card"><h3>Cobijas</h3>
            <div class="small">Infantil <strong>$25.00</strong></div>
            <div class="small">Individual <strong>$40.00</strong></div>
            <div class="small">Matrimonial <strong>$80.00</strong></div>
          </div>

          <div class="card"><h3>Cobertores / Edredones</h3>
            <div class="small">Individual <strong>$50.00</strong></div>
            <div class="small">Matrimonial <strong>$90.00</strong></div>
            <div class="small">King size <strong>$120.00</strong></div>
          </div>

          <div class="card"><h3>Servicio a domicilio</h3>
            <div class="small">Viaje redondo <strong>$30.00</strong></div>
            <div class="small">Ida o vuelta <strong>$20.00</strong></div>
          </div>

          <div class="card"><h3>Otros servicios</h3>
            <div class="small">Lavado por kilo <strong>$16.00/kg</strong></div>
            <div class="small">Planchado por prenda <strong>$12.00</strong></div>
          </div>
        </div>

        <!-- Añadimos apartado de testimonios (form + lista) -->
        <div style="margin-top:16px; display:grid; grid-template-columns:1fr 360px; gap:14px; align-items:start">
          <div>
            <h3>Deja tu testimonio</h3>
            <p class="small">Comparte tu experiencia con LavaFeliz. Los testimonios ayudan a otros clientes a decidir.</p>

            <form id="testimonial-form" style="background:var(--card); padding:12px; border-radius:12px;">
              <label>Nombre</label>
              <input id="t-name" placeholder="Ej. Ana P." required>

              <label>Valoración</label>
              <select id="t-rating">
                <option value="5">★★★★★ 5</option>
                <option value="4">★★★★ 4</option>
                <option value="3">★★★ 3</option>
                <option value="2">★★ 2</option>
                <option value="1">★ 1</option>
              </select>

              <label>Mensaje</label>
              <textarea id="t-message" placeholder="Escribe tu opinión..." required></textarea>

              <div style="display:flex; gap:8px; margin-top:10px">
                <button type="button" class="cta" id="t-submit">Enviar testimonio</button>
                <button type="button" class="btn-cancel" id="t-clear">Limpiar</button>
              </div>
            </form>

            <h4 style="margin-top:12px">Testimonios recientes</h4>
            <div id="testimonials-list" style="display:flex; flex-direction:column; gap:10px; margin-top:8px"></div>
          </div>

          <aside>
            <div class="guarantee">
              <h3>Garantía de satisfacción</h3>
              <p class="small">Si no quedas satisfecho con el servicio, lo revisamos y lo re-trabajamos sin costo adicional dentro de las 48 horas posteriores a la entrega.</p>
              <div class="badge">✔️ 48 horas — Revisión gratuita</div>
              <div class="meta">Política: prendas tratadas con cuidado. Consulta términos en tienda.</div>
            </div>

            <div style="margin-top:12px">
              <h4 style="margin:8px 0">Fotos del local</h4>
              <div class="gallery">
                <img src="img/Logo.jpeg" alt="Local limpio 1">
                <img src="img/Logo.jpeg" alt="Local limpio 2">
                <img src="img/Logo.jpeg" alt="Local limpio 3">
              </div>
              <div class="meta" style="margin-top:8px">Fotos reales del local — siempre ordenado y con controles de higiene.</div>
            </div>
          </aside>
        </div>

      </section>
<!--estilos de confianza-->
<style>
        /* --- CONTENEDOR PRINCIPAL --- */
#pageConfianza {
    padding: 20px 30px;
    max-width: 1100px;     /* No ocupa todo el ancho, deja espacio al menú */
    margin-left: auto;
    margin-right: auto;
}

/* --- TÍTULO PRINCIPAL --- */
#pageConfianza h2 {
    margin-bottom: 16px;
    font-size: 26px;
    font-weight: 700;
    text-align: left;
}

/* --- TARJETAS DE SERVICIOS (Cobijas, Cobertores, etc.) --- */
#pageConfianza .cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
    margin-bottom: 22px;
}

#pageConfianza .card {
    background: var(--card, #ffffff);
    padding: 18px;
    border-radius: 14px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.05);
    transition: 0.2s ease;
}

#pageConfianza .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.12);
}

#pageConfianza .card h3 {
    font-size: 20px;
    margin-bottom: 10px;
    border-bottom: 1px solid #eaeaea;
    padding-bottom: 6px;
}

#pageConfianza .card .small {
    font-size: 15px;
    margin: 5px 0;
    display: flex;
    justify-content: space-between;
    color: #444;
}

#pageConfianza .card strong {
    color: var(--primary, #005bbb);
}

/* --- FORMULARIO DE TESTIMONIOS --- */
#testimonial-form {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

#testimonial-form input,
#testimonial-form select,
#testimonial-form textarea {
    width: 100%;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #cfcfcf;
    font-size: 15px;
    background: #fafafa;
}

#testimonial-form textarea {
    resize: none;
    min-height: 80px;
}

#testimonial-form button.cta {
    flex: 1;
    background: var(--primary, #0077ff);
    color: white;
    border: none;
    padding: 10px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.2s;
}

#testimonial-form button.cta:hover {
    background: #005fcc;
}

#testimonial-form .btn-cancel {
    flex: 1;
    background: #ddd;
    border: none;
    padding: 10px;
    border-radius: 10px;
    cursor: pointer;
}

#testimonial-form .btn-cancel:hover {
    background: #c7c7c7;
}

/* --- LISTA DE TESTIMONIOS --- */
#testimonials-list .item {
    background: var(--card);
    padding: 12px;
    border-radius: 12px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

/* --- ASIDE (Garantía + Fotos) --- */
#pageConfianza aside {
    position: sticky;
    top: 15px;
}

#pageConfianza .guarantee {
    background: var(--card);
    padding: 16px;
    border-radius: 14px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.05);
}

#pageConfianza .guarantee .badge {
    margin-top: 10px;
    padding: 8px;
    background: #e8f7e8;
    border: 1px solid #9cd49c;
    color: #1b7a1b;
    font-weight: 600;
    border-radius: 10px;
}

#pageConfianza .gallery {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
}

#pageConfianza .gallery img {
    width: 100%;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
}

/* --- RESPONSIVE PARA LAPTOP & MOVIL --- */
@media (max-width: 900px) {
    #pageConfianza {
        padding: 15px;
    }

    #pageConfianza div[style*="grid"] {
        grid-template-columns: 1fr; /* Los testimonios y aside se apilan */
    }

    #pageConfianza aside {
        position: relative;
        top: 0;
    }
}
/* --- Tarjeta del testimonio --- */
.test-item {
    background: var(--card, #ffffff);
    padding: 14px;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    border: 1px solid rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.test-header {
    display: flex;
    justify-content: space-between;
    font-size: 16px;
}

.stars {
    color: #ffb400;
    font-size: 15px;
}

.test-msg {
    font-size: 14px;
    color: #444;
}

.test-date {
    color: #666;
    font-size: 12px;
}


</style>
<!--Script de Confianza-->
<script>
// ---------- TESTIMONIOS ----------
const tName = document.getElementById("t-name");
const tRating = document.getElementById("t-rating");
const tMessage = document.getElementById("t-message");
const tSubmit = document.getElementById("t-submit");
const tClear = document.getElementById("t-clear");
const testimonialsList = document.getElementById("testimonials-list");

// Evento: Enviar testimonio
tSubmit.addEventListener("click", () => {
    const name = tName.value.trim();
    const rating = tRating.value;
    const message = tMessage.value.trim();

    if (name === "" || message === "") {
        alert("Por favor completa todos los campos.");
        return;
    }

    // Crear tarjeta del testimonio
    const item = document.createElement("div");
    item.className = "test-item";
    item.innerHTML = `
        <div class="test-header">
            <strong>${name}</strong>
            <span class="stars">${"★".repeat(rating)}${"☆".repeat(5 - rating)}</span>
        </div>
        <p class="test-msg">${message}</p>
        <small class="test-date">Publicado: ${new Date().toLocaleDateString()}</small>
    `;

    testimonialsList.prepend(item); // Agrega el nuevo testimonio al inicio

    // Limpiar campos
    tName.value = "";
    tRating.value = "5";
    tMessage.value = "";
});

// Evento: Limpiar formulario
tClear.addEventListener("click", () => {
    tName.value = "";
    tRating.value = "5";
    tMessage.value = "";
});
</script>

  <!-- PEDIDOS -->
  <div id="pagePedidos" style="display:none">
    <h2>Pedidos</h2>

    <div class="filter-bar">
      <label>Mostrar:</label>
      <select id="order-filter" onchange="renderPedidos()">
        <option value="Todos">Todos</option>
        <option value="Pendiente">Pendientes</option>
        <option value="Entregado">Entregados</option>
      </select>
    </div>

    <div id="order-list"></div>
  </div>

    <!-- FORMAS DE PAGO -->
  <div id="pagePago" style="display:none;">
    <h2>Formas de Pago</h2>

    <div class="box" style="margin-bottom:20px; cursor:pointer;" onclick="mostrarPago('efectivo')">
      <h3>Efectivo</h3>
      <p>Paga directamente al entregar el servicio. Método rápido y sencillo.</p>
    </div>

    <div class="box" style="cursor:pointer;" onclick="mostrarPago('transferencia')">
      <h3>Transferencia</h3>
      <p>Paga mediante banca móvil o desde tu banco.</p>
    </div>

    <!-- EFECTIVO -->
    <div id="pagoEfectivo" class="form-box" style="display:none;">
      <h3>Pago en Efectivo</h3>
      <label>Nombre Completo</label>
      <input id="nombrePagoEfec" type="text" placeholder="Nombre de quien paga">

      <label>Cantidad a Pagar</label>
      <textarea id="descEfec" rows="3" placeholder="Cantidad..."></textarea>

      <button class="btn" style="background: #81C784;" onclick="confirmarEfectivo()">Confirmar pago en efectivo</button>
      <button class="btn" style="background:#7a7a7a;" onclick="cancelarPago()">Cancelar</button>
    </div>

    <!-- TRANSFERENCIA -->
    <div id="pagoTransferencia" class="form-box" style="display:none;">
      <h3>Transferencia</h3>
      <p><b>Banco:</b> Banco Bancomer</p>
      <p><b>Titular:</b> Enriqueta Morales</p>
      <p><b>Cuenta:</b> 155 140 3473</p>
      <p><b>Clave:</b> 012 180 0155140347 7</p>

      <button class="btn" onclick="copiarDatos()">Copiar datos de la cuenta</button>
      <button class="btn" style="background:#7a7a7a;" onclick="cancelarPago()">Cancelar</button>
    </div>
  </div>

  <script>
    // Funciones de Pago
function mostrarPago(tipo){
  document.getElementById('pagoEfectivo').style.display='none';
  document.getElementById('pagoTransferencia').style.display='none';

  if(tipo==='efectivo') document.getElementById('pagoEfectivo').style.display='block';
  if(tipo==='transferencia') document.getElementById('pagoTransferencia').style.display='block';
}

function cancelarPago(){
  document.getElementById('pagoEfectivo').style.display = 'none';
  document.getElementById('pagoTransferencia').style.display = 'none';
}

function confirmarEfectivo(){
  alert('Pago en efectivo confirmado');
  cancelarPago();
}

function copiarDatos(){
  const datos = "Banco Bancomer | Titular: Enriqueta Morales | Cuenta: 155 140 3473 | Clave: 012 180 0155140347 7";
  navigator.clipboard.writeText(datos);
  alert('Datos copiados correctamente');
}
  </script>

  <!-- CONTACTO -->
  <!-- SECCION DE CONTACTO-->
  <section id="pageContacto" class="screen" style="display:none">
    <br><br>

    <div class="contact">
    <!-- FORMULARIO -->
    <form id="contact-form" style="text-align:left;">

  <!-- QR UBICACIÓN -->
    <!-- CONTENEDOR PRINCIPAL EN DOS COLUMNAS -->
<div style="
  display:flex;
  flex-wrap:wrap;
  gap:20px;
  width:100%;
  max-width:800px;
  margin:auto;
  padding:10px;
">

  <!-- COLUMNA IZQUIERDA -->
  <div style="flex:1; min-width:260px;">

    <!-- QR UBICACIÓN -->
    <p class="small">📍 Escanea para abrir ubicación</p>
    <img
      src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://maps.app.goo.gl/Q6jx2t8pE4NKCdGq9?g_st=aw"
      alt="QR ubicación"
      style="border-radius:8px; width:150px; height:auto;">

    <!-- TELÉFONO -->
    <p class="small" style="margin-top:10px;">
      <strong>Teléfono:</strong>
      <a href="tel:+522224948639" style="color:#007bff;">2224948639</a>
    </p>

    <!-- HORARIO -->
    <p class="small" style="margin-top:10px;">
      <strong>Horario:</strong><br>
      Lun-Vier 8:00am - 6:00pm<br>
      Sab y Dom 8:00am - 4:00pm
    </p>

    <!-- DIRECCIÓN -->
    <p class="small" style="margin-top:10px;">
      📍 <strong>Dirección:</strong><br>
      H. Colegio Militar S/N, Sección Cuarta, CP 41240<br>
      <a href="https://maps.app.goo.gl/Q6jx2t8pE4NKCdGq9?g_st=aw" 
         target="_blank"
         style="color:#007bff; text-decoration:underline;">
         Ver en Google Maps
      </a>
    </p>

  </div>

  <!-- COLUMNA DERECHA (MAPA) -->
  <div style="flex:1; min-width:260px; max-width:400px;">

    <div style="
      position:relative;
      width:150%;
      height:350px;         /* ← tamaño del mapa */
      border-radius:10px;
      overflow:hidden;
    ">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3763.403447723113!2d-99.35631862392886!3d17.607418497888695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ec88c84db458ff%3A0xf9181f70b89e0ee2!2sXochihuehuetl%C3%A1n%2C%20Gro.!5e0!3m2!1ses!2smx!4v1732578930000!5m2!1ses!2smx"
        style="border:0; position:absolute; top:0; left:0; width:100%; height:100%;"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>

  </div>

</div>

</section>

</div>


<script>
  let idToDelete = null;

function openDeleteModal(id) {
  idToDelete = Number(id);
  document.getElementById('delPass').value = '';
  document.getElementById('modalDel').style.display = 'flex';
}

/* ---------- Reloj ---------- */
function actualizarFecha(){
  document.getElementById('fechaHora').textContent = new Date().toLocaleString();
}
setInterval(actualizarFecha,1000);
actualizarFecha();

/* ---------- Navegación ---------- */
function mostrar(p){
  const pages = ['pageInicio','pageConfianza','pagePedidos','pagePago','pageContacto'];
  pages.forEach(id => document.getElementById(id).style.display = (id === 'page'+p.charAt(0).toUpperCase()+p.slice(1)) ? 'block' : 'none');
  // fallback: simpler mapping
  document.getElementById('pageInicio').style.display = (p==='inicio') ? 'block' : 'none';
  document.getElementById('pageConfianza').style.display = (p==='confianza') ? 'block' : 'none';
  document.getElementById('pagePedidos').style.display = (p==='pedidos') ? 'block' : 'none';
  document.getElementById('pagePago').style.display = (p==='pago') ? 'block' : 'none';
  document.getElementById('pageContacto').style.display = (p==='contacto') ? 'block' : 'none';
}
/* Mostrar inicio por defecto */
mostrar('inicio');

/* ---------- Carousel simple ---------- */
let slideIndex = 0;
function showSlide(i){
  const track = document.querySelector('.carousel-track');
  const slides = track.children;
  slideIndex = (i + slides.length) % slides.length;
  track.style.transform = `translateX(${-slideIndex * 100}%)`;
}
function nextSlide(){ showSlide(slideIndex + 1); }
function prevSlide(){ showSlide(slideIndex - 1); }
setInterval(()=> nextSlide(),4000);

/* ---------- Form mostrar/ocultar ---------- */
function toggleForm(){
  const f = document.getElementById('formPedido');
  f.style.display = (f.style.display === 'block') ? 'none' : 'block';
  // set fechaPedido ahora
  const now = new Date();
  const pad = n => String(n).padStart(2,'0');
  document.getElementById('fechaPedido').value = `${now.getFullYear()}-${pad(now.getMonth()+1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
}
function cancelarForm(){
  document.getElementById('pedidoForm').reset();
  document.getElementById('totalKilos').textContent = '0.00';
  document.getElementById('formPedido').style.display = 'none';
}

/* ---------- Cálculo total kilos ---------- */
function calcularTotal(){
  const kilos = Number(document.getElementById('kilos').value) || 0;
  const total = kilos * 16;
  document.getElementById('totalKilos').textContent = total.toFixed(2);
}

/* ---------- API endpoints ---------- */
const API_GUARDAR = "guardarPedido.php";
const API_CARGAR = "cargarPedidos.php";
const API_UPDATE = "actualizarEstado.php";
const API_DELETE = "eliminarPedido.php";

/* ---------- Cargar pedidos y render ---------- */
let pedidos = [];

function cargarPedidos(nombre = '') {
    let url = API_CARGAR;
    if (nombre) {
        url += `?nombre=${encodeURIComponent(nombre)}`; // agregar parámetro si hay nombre
    }

    fetch(url)
        .then(r => r.json())
        .then(data => {
            pedidos = data; // actualizar variable global
            document.getElementById('contador').textContent = pedidos.length;
            renderPedidos(); // tu función que dibuja los pedidos
            // Calcular total
            let total = pedidos.reduce((acc, p) => acc + parseFloat(p.total), 0);
            document.getElementById('totalPagar').textContent = `Total a pagar: $${total.toFixed(2)}`;

            // Guardar total automáticamente en DB
            if (nombre) {
                fetch('guardar_total.php', {
                    method: 'POST',
                    headers: {'Content-Type':'application/x-www-form-urlencoded'},
                    body: `nombre=${encodeURIComponent(nombre)}&total=${total.toFixed(2)}`
                });
            }
        })
        .catch(e => console.error('Error al cargar pedidos', e));
}
document.addEventListener('DOMContentLoaded', () => {
    cargarPedidos();
});


function generarPDF(id) {
  window.open("pdfpedido.php?id=" + id, "_blank");
}

/* render pedidos segun filtro */
function renderPedidos(){
  const filtro = document.getElementById('order-filter').value;
  const cont = document.getElementById('order-list');
  cont.innerHTML = '';
  const list = pedidos.filter(p => (filtro==='Todos') ? true : (p.estado === filtro));
  if(list.length === 0) { cont.innerHTML = '<p>No hay pedidos.</p>'; return; }
  list.forEach(p => {
    const div = document.createElement('div');
    div.className = 'pedido-item';
    div.innerHTML = `
      <div style="flex:1">
        <div><strong>${escapeHtml(p.nombre)}</strong> &nbsp; <small>${p.telefono}</small></div>
        <div>Servicio: ${escapeHtml(p.tipoServicio)} • Entrega: ${p.fechaEntrega}</div>
        <!-- ⭐ NUEVA LÍNEA AÑADIDA ⭐ -->
        <div>Modo de entrega: ${escapeHtml(p.modoEntrega || '')}</div>
        <div>Kilos: ${p.kilos || 0} • Planchado: ${p.cantPrendas || 0}</div>
      </div>
      <div style="display:flex;gap:8px;align-items:center">
        <div class="estado-pill ${p.estado === 'Pendiente' ? 'estado-pendiente' : 'estado-entregado'}">${p.estado}</div>

        <!-- 🔥 BOTÓN PDF NUEVO -->
        <button class="small-btn" onclick="window.open('pdfpedido.php?id=${p.id}', '_blank')">PDF</button>
        ${p.estado === 'Pendiente' ? `<button class="small-btn" onclick="marcarEntregado(${p.id}, this)">Entregado</button>` : `<button class="small-btn" disabled style="opacity:0.6">Entregado</button>`}
        <button class="small-btn btn-delete" onclick="openDeleteModal(${p.id})">Eliminar</button>
      </div>
    `;
    cont.appendChild(div);
  });
}

/* ---------- Escape (para seguridad básica al mostrar) ---------- */
function escapeHtml(text){
  if(!text) return '';
  return text.replace(/[&<>"'`=\/]/g, function(s){ return ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;'}[s]); });
}

/* ---------- Guardar pedido ---------- */
function guardarPedidoBD(e){
  e.preventDefault();
  const form = document.getElementById('pedidoForm');

  // Validaciones
  const tel = document.getElementById('telefono').value || '';
  if(tel.length !== 10){ alert('Teléfono debe tener 10 dígitos'); return; }

  const fd = new FormData(form);

  fetch(API_GUARDAR, { method:'POST', body: fd })
    .then(r => r.json())
    .then(resp => {
      if(resp.success){
        alert('Pedido guardado');
        form.reset();
        document.getElementById('totalKilos').textContent = '0.00';
        cargarPedidos(); // actualizar lista desde BD
        // ocultar form
        document.getElementById('formPedido').style.display = 'none';
      } else {
        alert('Error: ' + (resp.error || 'no se pudo guardar'));
        console.error(resp);
      }
    })
    .catch(err => { console.error(err); alert('Error de conexión'); });
}

/* ---------- Marcar entregado ---------- */
function marcarEntregado(id, btn){
  btn.disabled = true;
  fetch(API_UPDATE, { method:'POST', body: new URLSearchParams({ id }) })
    .then(r => r.json())
    .then(resp => {
      if(resp.success){
        const p = pedidos.find(x => x.id == id);
        if(p) p.estado = 'Entregado';
        renderPedidos();
      } else {
        alert('Error al actualizar');
        btn.disabled = false;
      }
    })
    .catch(e => { console.error(e); btn.disabled = false; alert('Error de conexión'); });
}

/* ---------- Eliminar con modal ---------- */
let deleting = false;

function confirmDelete() {
  if (deleting) return; // 👈 evita doble ejecución
  deleting = true;

  if (!Number.isInteger(idToDelete) || idToDelete <= 0) {
    alert('ID inválido');
    deleting = false;
    return;
  }

  const pass = document.getElementById('delPass').value.trim();
  if (!pass) {
    alert('Ingresa contraseña');
    deleting = false;
    return;
  }

  fetch(API_DELETE, {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({ id: idToDelete, pass })
  })
  .then(r => r.json())
  .then(resp => {
    if (resp.success) {
      alert(resp.message || 'Pedido eliminado');
      closeModal();
      cargarPedidos();
    } else {
      alert(resp.error || 'Error al eliminar');
    }
  })
  .catch(() => {
    alert('Error de conexión al eliminar el pedido');
  })
  .finally(() => {
    deleting = false;
  });
}


function closeModal() {
  document.getElementById('modalDel').style.display = 'none';
  document.getElementById('delPass').value = '';
  idToDelete = null;
}







</script>

<!-- Footer de derechos de autor -->
<!--<footer id="copyrightFooter">
  <p>&copy; 2025 Web Solutions. Todos los derechos reservados.</p>
  <p>
    Todo el contenido de este sitio, incluyendo textos, imágenes, diseño y código, está protegido por derechos de autor y no puede ser reproducido sin autorización expresa.
  </p>
  <p>
    Contacto para autorización: <a href="valerianofrancisco13@gmail.com">valerianofrancisco13@gmail.com</a>
  </p>
</footer>

<style>
  /* Footer fijo al final de la página */
  #copyrightFooter {
    position: fixed;       /* Fijo en la pantalla */
    bottom: 0;             /* Parte inferior */
    left: 0;
    width: 100%;           /* Ancho completo */
    background-color: #222; 
    color: #fff; 
    text-align: center;
    padding: 14px 9px;
    font-size: 4px;
    line-height: 1.4;
    z-index: 1000;         /* Que esté sobre otros elementos */
    box-shadow: 0 -2px 5px rgba(0,0,0,0.3);
  }

  #copyrightFooter a {
    color: #00aaff;
    text-decoration: none;
  }

  #copyrightFooter a:hover {
    text-decoration: underline;
  }

  /* Adaptación para móviles */
  @media screen and (max-width: 600px) {
    #copyrightFooter {
      font-size: 12px;
      padding: 10px 5px;
    }
  }
</style>-->
<!-- FUERA DE CUALQUIER <form> -->
<div class="modal" id="modalDel">
  <div class="card">
    <h3>Eliminar pedido</h3>
    <p>Ingresa contraseña para eliminar:</p>

    <input id="delPass" type="password" placeholder="Contraseña" />

    <div style="margin-top:12px;display:flex;gap:10px;justify-content:center">
      <button type="button" class="btn" onclick="confirmDelete()">Eliminar</button>
      <button type="button" class="btn" style="background:#777;color:#fff"
              onclick="closeModal()">Cancelar</button>
    </div>
  </div>
</div>





</body>
</html>
