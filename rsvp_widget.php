<?php /* rsvp_widget.php — Formulario incrustable */ ?>
<section class="card" id="rsvp-card" style="margin-top:16px">
  <div class="card-head"><h2 class="card-title">Confirmá tu asistencia</h2></div>

  <form id="rsvpForm" onsubmit="return RSVP_submit(event)" class="form-row">
    <div class="form-row" style="display:flex;gap:10px;flex-wrap:wrap">
      <label class="form-label" for="rsvp_mode">¿Venís solo o en grupo?</label>
      <select id="rsvp_mode" class="form-input" style="max-width:220px">
        <option value="single">Solo yo</option>
        <option value="family">Grupo familiar</option>
      </select>
    </div>

    <label class="form-label" for="rsvp_name">Tu Nombre Completo</label>
    <input id="rsvp_name" class="form-input" placeholder="Ej.: María Gómez" required>

    <label class="form-label" for="rsvp_message">Dedicale unas palabras a Guada</label>
    <p class="note" style="margin: -4px 0 8px; font-size: 0.9rem; font-style: italic;">
      "Las palabras sinceras llenan el corazón. Expresá lo que sentís, será un regalo inolvidable."
    </p>
    <textarea id="rsvp_message" class="form-input" rows="3" placeholder="Escribí tu mensaje para Guada..." style="resize: vertical; min-height: 80px;"></textarea>

    <!-- Caja "Solo yo" (oculta por defecto, ya que "Solo yo" implica 0 invitados extra) -->
    <div id="rsvp_single_box" style="display:none">
      <label class="form-label" for="rsvp_guests">¿Quiénes van con vos?</label>
      <select id="rsvp_guests" class="form-input">
        <option value="0">Solo yo</option>
        <option value="1">+1</option><option value="2">+2</option>
        <option value="3">+3</option><option value="4">+4</option>
      </select>
    </div>

    <div id="rsvp_family_box" style="display:none">
      <div class="form-label">Miembros del grupo (además de vos)</div>
      <div id="family_list" class="form-row" style="display:grid;gap:8px"></div>
      <button class="btn" type="button" onclick="RSVP_addMember()">+ Agregar integrante</button>
      <p class="note" style="margin:6px 0 0; font-size: 0.9rem">Cada integrante cuenta como comensal; el titular se suma automáticamente.</p>
    </div>

    <label class="form-label" for="rsvp_details">Algo que debamos saber (dieta, alergias...)</label>
    <textarea id="rsvp_details" class="form-input" rows="3" placeholder="Opcional"></textarea>

    <input type="text" name="hpt" id="rsvp_hpt" style="display:none" tabindex="-1" autocomplete="off">

    <button class="btn" type="submit">Enviar confirmación</button>
    <p id="rsvp_msg" class="note" role="status" style="margin-top:8px"></p>
  </form>
</section>

<script>
(function(){
  const modeSel = document.getElementById('rsvp_mode');
  const boxSingle = document.getElementById('rsvp_single_box');
  const boxFamily = document.getElementById('rsvp_family_box');
  
  // Inicializar estado
  handleMode();

  modeSel.addEventListener('change', handleMode);

  function handleMode(){
    const mode = modeSel.value;
    if (mode==='family') { 
      boxFamily.style.display='block'; 
      boxSingle.style.display='none'; 
    } else { 
      // Si es "Solo yo", ocultamos ambas cajas (la de +1 y la de familia)
      boxFamily.style.display='none'; 
      boxSingle.style.display='none'; 
      // Reseteamos el select de guests a 0 por si acaso
      document.getElementById('rsvp_guests').value = '0';
    }
  }
})();
let RSVP_memberId = 0;
function RSVP_addMember(val=''){
  const wrap = document.getElementById('family_list');
  const id = ++RSVP_memberId;
  const row = document.createElement('div');
  row.innerHTML = `
    <div style="display:flex;gap:8px;align-items:center">
      <input class="form-input" placeholder="Nombre del integrante" value="${val?String(val).replace(/"/g,'&quot;'):''}" data-member>
      <button type="button" class="btn-ghost" onclick="this.parentNode.parentNode.remove()">✖</button>
    </div>`;
  wrap.appendChild(row);
}
async function RSVP_submit(e){
  e.preventDefault();
  const msg = document.getElementById('rsvp_msg');
  msg.textContent = '';

  const mode = document.getElementById('rsvp_mode').value;
  const name = document.getElementById('rsvp_name').value.trim();
  const message = document.getElementById('rsvp_message').value.trim();
  const details = document.getElementById('rsvp_details').value.trim();
  const hpt = document.getElementById('rsvp_hpt').value;

  if (!name) { msg.textContent='Escribí tu nombre, por favor.'; return false; }

  const fd = new FormData();
  fd.append('mode', mode);
  fd.append('name', name);
  fd.append('message', message);
  fd.append('details', details);
  fd.append('hpt', hpt);

  if (mode==='family') {
    const members = Array.from(document.querySelectorAll('#family_list [data-member]'))
      .map(i=>i.value.trim()).filter(Boolean);
    members.forEach(m => fd.append('members[]', m));
  } else {
    const guests = document.getElementById('rsvp_guests').value || '0';
    fd.append('guests', guests);
  }

  try{
    const res = await fetch('rsvp.php',{ method:'POST', body: fd });
    const data = await res.json();
    if (data.ok) {
      msg.textContent = data.message + ' (Reserva a nombre de ' + data.name + ', total estimado: ' + data.total_people + ')';
      document.getElementById('rsvpForm').reset();
      document.getElementById('family_list').innerHTML='';
      document.getElementById('rsvp_single_box').style.display='block';
      document.getElementById('rsvp_family_box').style.display='none';
      document.getElementById('rsvp_mode').value='single';
    } else {
      msg.textContent = data.error || 'No pudimos guardar tu confirmación.';
    }
  } catch(err){
    msg.textContent = 'Error de conexión. Intentá otra vez.';
  }
  return false;
}
</script>
