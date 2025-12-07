/* ===========================
   UTILIDADES DE MODALES
=========================== */
function openModal(el) {
  if (!el) return;
  el.classList.add('modal--open');
  const focusable = el.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
  if (focusable) focusable.focus();
  document.addEventListener('keydown', escCloser);
}
function closeModal(el) {
  if (!el) return;
  el.classList.remove('modal--open');
  document.removeEventListener('keydown', escCloser);
}
function escCloser(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal.modal--open').forEach(m => m.classList.remove('modal--open'));
  }
}

/* ===========================
   SELECTORES GLOBALES (modales)
=========================== */
const welcomeModal = document.getElementById('welcome-modal');
const mapModal = document.getElementById('map-modal');
const rsvpModal = document.getElementById('rsvp-modal');
const lightboxModal = document.getElementById('lightbox-modal');

/* ===== EXPORTED/LLAMADAS DESDE HTML ===== */
function openMapModal() { openModal(mapModal); }
function closeMapModal() { closeModal(mapModal); }
function openRSVPModal() { openModal(rsvpModal); }
function closeRSVPModal() { closeModal(rsvpModal); }
window.openMapModal = openMapModal;
window.closeMapModal = closeMapModal;
window.openRSVPModal = openRSVPModal;
window.closeRSVPModal = closeRSVPModal;

/* Cierre por click en overlay */
document.querySelectorAll('.modal').forEach(m => {
  m.addEventListener('click', (e) => { if (e.target === m) closeModal(m); });
});

/* ===========================
   MÚSICA + MODAL BIENVENIDA (fallback si no hay MP3)
=========================== */
const bgMusic = document.getElementById('backgroundMusic');
const musicToggleBtn = document.getElementById('music-toggle-btn');

if (bgMusic) {
  bgMusic.addEventListener('error', () => {
    if (musicToggleBtn) {
      musicToggleBtn.style.display = 'none';
      musicToggleBtn.setAttribute('aria-hidden', 'true');
    }
  }, { once: true });
}

function handleWelcome(withMusic) {
  if (withMusic && bgMusic) {
    bgMusic.play().then(() => {
      musicToggleBtn?.setAttribute('aria-pressed', 'true');
    }).catch(() => { /* si falla autoplay, no pasa nada */ });
  } else {
    bgMusic?.pause();
    musicToggleBtn?.setAttribute('aria-pressed', 'false');
  }
  closeWelcomeModal();
}
function closeWelcomeModal() { closeModal(welcomeModal); }
window.handleWelcome = handleWelcome;
window.closeWelcomeModal = closeWelcomeModal;

if (musicToggleBtn) {
  musicToggleBtn.addEventListener('click', () => {
    if (!bgMusic) return;
    if (bgMusic.paused) {
      bgMusic.play().then(() => musicToggleBtn.setAttribute('aria-pressed', 'true'));
    } else {
      bgMusic.pause(); musicToggleBtn.setAttribute('aria-pressed', 'false');
    }
  });
}

/* Mostrar bienvenida al cargar */
document.addEventListener('DOMContentLoaded', () => {
  if (welcomeModal) openModal(welcomeModal);
});

/* ===========================
   CUENTA REGRESIVA
=========================== */
function startCountdown() {
  const sec = document.querySelector('[data-countdown]');
  if (!sec) return;
  const targetStr = sec.getAttribute('data-countdown');
  const target = new Date(targetStr).getTime();
  const dEl = document.getElementById('days');
  const hEl = document.getElementById('hours');
  const mEl = document.getElementById('minutes');
  const sEl = document.getElementById('seconds');

  function pad(n) { return n.toString().padStart(2, '0'); }
  function tick() {
    const now = Date.now();
    let diff = Math.max(0, target - now);
    const days = Math.floor(diff / (1000 * 60 * 60 * 24)); diff -= days * (1000 * 60 * 60 * 24);
    const hours = Math.floor(diff / (1000 * 60 * 60)); diff -= hours * (1000 * 60 * 60);
    const minutes = Math.floor(diff / (1000 * 60)); diff -= minutes * (1000 * 60);
    const seconds = Math.floor(diff / 1000);
    dEl && (dEl.textContent = pad(days));
    hEl && (hEl.textContent = pad(hours));
    mEl && (mEl.textContent = pad(minutes));
    sEl && (sEl.textContent = pad(seconds));
  }
  tick(); setInterval(tick, 1000);
}
document.addEventListener('DOMContentLoaded', startCountdown);

/* ===========================
   COPY ALIAS FUNCTIONALITY
=========================== */
function copyAlias() {
  const aliasText = document.getElementById('aliasText');
  const copyBtn = document.getElementById('copyBtnText');
  const text = aliasText.textContent.trim();

  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text).then(() => {
      // Success feedback
      copyBtn.textContent = '✓ Copiado!';
      copyBtn.parentElement.style.background = 'linear-gradient(135deg, #4ade80, #22c55e)';

      setTimeout(() => {
        copyBtn.textContent = 'Copiar alias';
        copyBtn.parentElement.style.background = '';
      }, 2000);
    }).catch(() => {
      fallbackCopy(text, copyBtn);
    });
  } else {
    fallbackCopy(text, copyBtn);
  }
}

function fallbackCopy(text, btn) {
  const textarea = document.createElement('textarea');
  textarea.value = text;
  textarea.style.position = 'fixed';
  textarea.style.opacity = '0';
  document.body.appendChild(textarea);
  textarea.select();
  try {
    document.execCommand('copy');
    btn.textContent = '✓ Copiado!';
    btn.parentElement.style.background = 'linear-gradient(135deg, #4ade80, #22c55e)';
    setTimeout(() => {
      btn.textContent = 'Copiar alias';
      btn.parentElement.style.background = '';
    }, 2000);
  } catch (err) {
    alert('No se pudo copiar. Por favor, seleccioná y copiá manualmente.');
  }
  document.body.removeChild(textarea);
}
window.copyAlias = copyAlias;

/* ===========================
   GALERÍA LIGHTBOX
=========================== */
const lightboxImg = document.getElementById('lightbox-image');
const lightboxCaption = document.getElementById('lightbox-caption');
let galleryItems = [], currentIndex = 0;

function openLightbox(idx) {
  currentIndex = idx;
  const el = galleryItems[currentIndex]; if (!el) return;
  lightboxImg.src = el.src; lightboxImg.alt = el.alt || '';
  lightboxCaption.textContent = el.getAttribute('data-caption') || el.alt || '';
  openModal(lightboxModal);
}
function closeLightbox() { closeModal(lightboxModal); }
function lightboxPrev() { if (!galleryItems.length) return; currentIndex = (currentIndex - 1 + galleryItems.length) % galleryItems.length; openLightbox(currentIndex); }
function lightboxNext() { if (!galleryItems.length) return; currentIndex = (currentIndex + 1) % galleryItems.length; openLightbox(currentIndex); }
window.lightboxPrev = lightboxPrev;
window.lightboxNext = lightboxNext;
window.closeLightbox = closeLightbox;

document.addEventListener('DOMContentLoaded', () => {
  // Get gallery items from carousel
  galleryItems = [
    { src: 'assets/fotos/guada1.png', alt: 'Guadalupe 1' },
    { src: 'assets/fotos/guada2.png', alt: 'Guadalupe 2' },
    { src: 'assets/fotos/guada3.png', alt: 'Guadalupe 3' },
    { src: 'assets/fotos/guada4.png', alt: 'Guadalupe 4' },
    { src: 'assets/fotos/guada5.png', alt: 'Guadalupe 5' },
    { src: 'assets/fotos/guada6.png', alt: 'Guadalupe 6' },
    { src: 'assets/fotos/guada7.png', alt: 'Guadalupe 7' },
    { src: 'assets/fotos/guada8.png', alt: 'Guadalupe 8' },
    { src: 'assets/fotos/guada9.png', alt: 'Guadalupe 9' },
    { src: 'assets/fotos/guada10.png', alt: 'Guadalupe 10' }
  ];

  // Initialize carousel dots
  initCarouselDots();
});
lightboxModal?.addEventListener('click', (e) => { if (e.target === lightboxModal) closeLightbox(); });

/* ===========================
   CAROUSEL NAVIGATION
=========================== */
function scrollCarousel(direction) {
  const track = document.getElementById('carouselTrack');
  if (!track) return;

  const itemWidth = track.querySelector('.carousel-item')?.offsetWidth || 320;
  const gap = 16;
  const scrollAmount = (itemWidth + gap) * direction;

  track.scrollBy({
    left: scrollAmount,
    behavior: 'smooth'
  });
}

function initCarouselDots() {
  const track = document.getElementById('carouselTrack');
  const dotsContainer = document.getElementById('carouselDots');
  if (!track || !dotsContainer) return;

  const items = track.querySelectorAll('.carousel-item');

  // Create dots
  items.forEach((_, index) => {
    const dot = document.createElement('button');
    dot.className = 'carousel-dot';
    dot.setAttribute('aria-label', `Ir a foto ${index + 1}`);
    dot.onclick = () => scrollToItem(index);
    dotsContainer.appendChild(dot);
  });

  // Update active dot on scroll
  track.addEventListener('scroll', updateActiveDot);
  updateActiveDot(); // Initial update
}

function scrollToItem(index) {
  const track = document.getElementById('carouselTrack');
  if (!track) return;

  const items = track.querySelectorAll('.carousel-item');
  const item = items[index];
  if (!item) return;

  track.scrollTo({
    left: item.offsetLeft - 4,
    behavior: 'smooth'
  });
}

function updateActiveDot() {
  const track = document.getElementById('carouselTrack');
  const dotsContainer = document.getElementById('carouselDots');
  if (!track || !dotsContainer) return;

  const items = track.querySelectorAll('.carousel-item');
  const dots = dotsContainer.querySelectorAll('.carousel-dot');

  const scrollLeft = track.scrollLeft;
  const itemWidth = items[0]?.offsetWidth || 320;
  const gap = 16;

  const activeIndex = Math.round(scrollLeft / (itemWidth + gap));

  dots.forEach((dot, index) => {
    if (index === activeIndex) {
      dot.classList.add('active');
    } else {
      dot.classList.remove('active');
    }
  });
}

window.scrollCarousel = scrollCarousel;
window.initCarouselDots = initCarouselDots;

/* ===========================
   RSVP - CAMPOS DINÁMICOS + ENVÍO
=========================== */
function renderAttendeesFields() {
  const guestsEl = document.getElementById('guests');
  const wrap = document.getElementById('attendees-fields');
  if (!guestsEl || !wrap) return;

  const n = Math.max(1, Math.min(10, parseInt(guestsEl.value || '1', 10)));
  wrap.innerHTML = '';

  for (let i = 1; i <= n; i++) {
    const block = document.createElement('div');
    block.className = 'card';
    block.style.padding = '14px 14px';
    block.style.margin = '12px 0';

    block.innerHTML = `
      <div class="card-head" style="margin-bottom:8px">
        <h3 class="card-title" style="font-size:1.25rem">Asistente ${i}</h3>
      </div>

      <label class="form-label" for="attendee_name_${i}">Nombre (opcional)</label>
      <input class="form-input" id="attendee_name_${i}" name="attendee_name[${i}]" type="text" placeholder="Nombre del asistente">

      <label class="form-label" for="diet_${i}">Restricción alimentaria</label>
      <select class="form-input" id="diet_${i}" name="diet[${i}]" onchange="toggleAllergyInput(${i})">
        <option value="ninguno">Ninguna</option>
        <option value="celiaco">Soy celíaco/a</option>
        <option value="diabetico">Soy diabético/a</option>
        <option value="alergias">Alergias/Intolerancias</option>
      </select>

      <div id="alergias_wrap_${i}" style="display:none; margin-top:8px">
        <label class="form-label" for="alergias_${i}">¿A qué eres alérgico/intolerante?</label>
        <input class="form-input" id="alergias_${i}" name="alergias[${i}]" type="text" placeholder="Ej: maní, lactosa…">
      </div>

      <label class="form-check" for="kid_${i}">
        <input type="checkbox" id="kid_${i}" name="kid[${i}]" value="1">
        Es niño/a (menú kids)
      </label>
    `;
    wrap.appendChild(block);
  }
}
function toggleAllergyInput(i) {
  const sel = document.getElementById(`diet_${i}`);
  const box = document.getElementById(`alergias_wrap_${i}`);
  if (!sel || !box) return;
  box.style.display = (sel.value === 'alergias') ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', renderAttendeesFields);
// Re-render al cambiar #guests
document.addEventListener('DOMContentLoaded', () => {
  const guestsEl = document.getElementById('guests');
  guestsEl?.addEventListener('input', renderAttendeesFields);
});

async function submitRSVP(e) {
  e.preventDefault();
  const form = document.getElementById('rsvp-form');
  const feedback = document.getElementById('rsvp-feedback');
  const fd = new FormData(form);

  // === Recolectar asistentes dinámicos y adjuntar como JSON ===
  const attendees = [];
  const blocks = document.querySelectorAll('#attendees-fields .card');
  blocks.forEach((_, idx) => {
    const i = idx + 1; // coincide con los IDs
    const name = document.getElementById(`attendee_name_${i}`)?.value?.trim() || '';
    const diet = document.getElementById(`diet_${i}`)?.value || 'ninguno';
    const intolerance = document.getElementById(`alergias_${i}`)?.value?.trim() || '';
    const is_child = document.getElementById(`kid_${i}`)?.checked ? 1 : 0;
    attendees.push({ name, diet, intolerance, is_child });
  });
  fd.append('attendees', JSON.stringify(attendees));

  try {
    const res = await fetch('process_rsvp.php', { method: 'POST', body: fd });
    const raw = await res.text();
    let data = null;
    try { data = JSON.parse(raw); } catch (_err) {
      console.error('Respuesta no JSON del servidor:\n', raw);
      throw new Error('El servidor no devolvió JSON válido. Revisa el log/console.');
    }

    if (!res.ok || !data || !data.success) {
      const msg = (data && data.message) ? data.message : 'No se pudo registrar. Intenta nuevamente.';
      throw new Error(msg);
    }

    feedback.textContent = '¡Gracias! Confirmación registrada.';
    form.reset();
    renderAttendeesFields();
    setTimeout(() => { closeRSVPModal(); }, 900);
  } catch (err) {
    console.error(err);
    feedback.textContent = err.message || 'Error de comunicación. Revisa tu conexión.';
  }
}
window.submitRSVP = submitRSVP;

/* ===========================
   ABRIR APP DE MAPAS (opcional)
=========================== */
function openMapsApp() {
  const lat = -29.4131;
  const lng = -66.8506;
  const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent);

  const options = [
    { name: 'Google Maps', url: `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}&travelmode=driving` },
    { name: 'Waze', url: `https://waze.com/ul?ll=${lat},${lng}&navigate=yes` }
  ];
  if (isIOS) options.unshift({ name: 'Apple Maps', url: `https://maps.apple.com/?daddr=${lat},${lng}&dirflg=d` });

  let selector = '¿Con qué aplicación quieres abrir la ubicación?\n';
  options.forEach((opt, i) => selector += `${i + 1}. ${opt.name}\n`);
  const choice = prompt(selector);
  const idx = parseInt(choice, 10) - 1;
  if (options[idx]) window.open(options[idx].url, '_blank');
}
window.openMapsApp = openMapsApp;

/* ===========================
   BACKGROUND REVEAL AL SCROLL
=========================== */
const pageBg = document.querySelector('.page-bg');
(function () {
  if (!pageBg) return;
  let ticking = false;
  function onScroll() {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        const y = window.scrollY || window.pageYOffset || 0;
        // 0 → 0px (nítido), 1 → 300px (difumina/oscurece un poco)
        const t = Math.min(1, y / 300);
        const opacity = 1 - t * 0.25;        // baja opacidad leve
        const blur = t * 2.5;                // aplica blur leve
        pageBg.style.opacity = String(opacity);
        pageBg.style.filter = `saturate(105%) blur(${blur}px)`;
        ticking = false;
      });
      ticking = true;
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // inicial
})();
// v02/script.js

/* ===== Modal helpers Pro ===== */
function openRSVPPro() {
  const m = document.getElementById('rsvp-pro-modal');
  if (!m) return;
  m.style.display = 'block';
  m.setAttribute('aria-hidden', 'false');
  renderProAttendeesFields();
}
function closeRSVPPro() {
  const m = document.getElementById('rsvp-pro-modal');
  if (!m) return;
  m.setAttribute('aria-hidden', 'true');
  m.style.display = 'none';
  const f = document.getElementById('rsvp-pro-form');
  if (f) { f.reset(); }
  const c = document.getElementById('pro_attendees_fields');
  if (c) { c.innerHTML = ''; }
  const fb = document.getElementById('pro_feedback');
  if (fb) { fb.innerHTML = ''; }
}

/* ===== Render dinámico de asistentes (Pro) ===== */
function renderProAttendeesFields() {
  const guestsEl = document.getElementById('pro_guests');
  const wrap = document.getElementById('pro_attendees_fields');
  if (!guestsEl || !wrap) return;

  const n = Math.max(1, Math.min(10, parseInt(guestsEl.value || '1', 10)));
  wrap.innerHTML = '';

  for (let i = 1; i <= n; i++) {
    const block = document.createElement('div');
    block.className = 'card invitation-card';
    block.style.padding = '14px 14px';
    block.style.margin = '12px 0';
    block.innerHTML = `
      <div class="card-head" style="margin-bottom:6px">
        <h6 class="section-title m-0">Asistente ${i}</h6>
      </div>

      <label class="form-label" for="pro_attendee_name_${i}">Nombre (opcional)</label>
      <input class="form-input form-control" id="pro_attendee_name_${i}" type="text" placeholder="Nombre">

      <label class="form-label mt-2" for="pro_diet_${i}">Restricción alimentaria</label>
      <select class="form-input form-select" id="pro_diet_${i}" onchange="proToggleAllergy(${i})">
        <option value="ninguno">Ninguna</option>
        <option value="celiaco">Soy celíaco/a</option>
        <option value="diabetico">Soy diabético/a</option>
        <option value="alergias">Alergias/Intolerancias</option>
      </select>

      <div id="pro_alergias_wrap_${i}" style="display:none; margin-top:8px">
        <label class="form-label" for="pro_alergias_${i}">¿A qué eres alérgico/intolerante?</label>
        <input class="form-input form-control" id="pro_alergias_${i}" type="text" placeholder="Ej: maní, lactosa…">
      </div>

      <label class="form-check mt-2" for="pro_kid_${i}">
        <input type="checkbox" id="pro_kid_${i}" value="1"> Es niño/a (menú kids)
      </label>
    `;
    wrap.appendChild(block);
  }
}
function proToggleAllergy(i) {
  const sel = document.getElementById(`pro_diet_${i}`);
  const box = document.getElementById(`pro_alergias_wrap_${i}`);
  if (!sel || !box) return;
  box.style.display = (sel.value === 'alergias') ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('pro_guests')?.addEventListener('input', renderProAttendeesFields);
});

/* ===== Envío Pro: todo en una fila de confirmations (attendees_json) ===== */
async function submitRSVPPro(e) {
  e.preventDefault();
  const feedback = document.getElementById('pro_feedback');

  const name = document.getElementById('pro_name')?.value?.trim() || '';
  const guests = parseInt(document.getElementById('pro_guests')?.value || '1', 10);
  const details = document.getElementById('pro_details')?.value?.trim() || '';

  const attendees = [];
  const blocks = document.querySelectorAll('#pro_attendees_fields .card');
  blocks.forEach((_, idx) => {
    const i = idx + 1;
    attendees.push({
      name: document.getElementById(`pro_attendee_name_${i}`)?.value?.trim() || '',
      diet: document.getElementById(`pro_diet_${i}`)?.value || 'ninguno',
      intolerance: document.getElementById(`pro_alergias_${i}`)?.value?.trim() || '',
      is_child: document.getElementById(`pro_kid_${i}`)?.checked ? 1 : 0,
    });
  });

  try {
    const res = await fetch('rsvp.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name, guests, details, attendees })
    });
    const data = await res.json().catch(() => null);
    if (!res.ok || !data || !data.success) {
      throw new Error(data?.message || 'No se pudo registrar. Intenta nuevamente.');
    }
    feedback.innerHTML = '<div class="alert alert-success">✔ ¡Confirmación registrada!</div>';
    setTimeout(() => closeRSVPPro(), 900);
  } catch (err) {
    console.error(err);
    feedback.innerHTML = `<div class="alert alert-danger">❌ ${err.message || 'Error en el servidor'}</div>`;
  }
}
window.openRSVPPro = openRSVPPro;
window.closeRSVPPro = closeRSVPPro;
window.submitRSVPPro = submitRSVPPro;
