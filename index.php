<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Guadalupe · Mis XV Años</title>

  <!-- Tipografías -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@400;500;700&family=Great+Vibes&display=swap" rel="stylesheet"/>

  <!-- Estilos -->
  <link rel="stylesheet" href="styles.css"/>
  <link rel="stylesheet" href="gallery-styles.css"/>
</head>
<body>

<!-- Video de fondo -->
<video id="video-background" autoplay muted loop playsinline>
  <source src="assets/balet2.mp4" type="video/mp4">
  Tu navegador no soporta videos HTML5.
</video>

<!-- Capa semitransparente -->
<div class="video-overlay"></div>

  <!-- Fondo (brilloyperlas + vela al scroll) <div class="page-bg" aria-hidden="true"></div> -->
 

  <!-- ===== HERO ===== -->
  <header class="site-hero">

    <div class="hero-brand">
      
      <h1 class="brand-title">Guadalupe</h1>
      <p class="brand-sub">
        Mis XV Años
      </p>
    </div>

    <span class="sparkle s1" aria-hidden="true"></span>
    <span class="sparkle s2" aria-hidden="true"></span>
  </header>

  <!-- Música -->
  <button id="music-toggle-btn" class="btn music-toggle-btn" type="button" aria-pressed="false" title="Reproducir música">♪</button>
  <audio id="backgroundMusic" src="assets/placeholder-music.mp3" loop preload="none"></audio>

  <!-- ========= MODAL BIENVENIDA ========= -->
  <div id="welcome-modal" class="modal" role="dialog" aria-labelledby="welcome-title" aria-modal="true">
    <div class="modal__dialog">
      <button class="modal__close" aria-label="Cerrar" onclick="closeWelcomeModal()">×</button>
      <div class="modal__body text-center">
        <p class="wm-overline">Bienvenidos a la invitación de</p>
        <h2 id="welcome-title" class="wm-title">Guadalupe</h2>
        <p class="wm-sub">La música de fondo es parte de la experiencia</p>
        <div class="wm-actions">
          <button class="btn btn-rose" onclick="handleWelcome(true)">Ingresar con música</button>
          <button class="btn btn-ghost" onclick="handleWelcome(false)">Ingresar sin música</button>
        </div>
      </div>
    </div>

  </div>

  <main class="page">

    <!-- ===== Cuenta regresiva ===== -->
    <section class="card hero-card" data-countdown="2025-12-18T21:00:00-03:00" aria-label="Cuenta regresiva">
      <div class="card-head">
   

        <div class="title-with-sparkles">
           <h2 class="card-title">Cuenta Regresiva</h2>
         
        </div>
      </div>
      <div class="count-pills">
        <div class="pill"><div id="days" class="pill-num">00</div><div class="pill-lbl">Días</div></div>
        <div class="pill"><div id="hours" class="pill-num">00</div><div class="pill-lbl">Horas</div></div>
        <div class="pill"><div id="minutes" class="pill-num">00</div><div class="pill-lbl">Min</div></div>
        <div class="pill"><div id="seconds" class="pill-num">00</div><div class="pill-lbl">Seg</div></div>
      </div>
    </section>

    <!-- ===== Cuándo ===== -->
    <section class="card">
      <lord-icon
          src="https://cdn.lordicon.com/yrxnwkni.json"
          trigger="loop"
          delay="2500"
          colors="primary:#e38cab,secondary:#ffd8e5">
        </lord-icon>

      <ul class="meta">
        
        <li><strong>Fecha:</strong> Jueves, 18 de Diciembre de 2025</li>
        <li><strong>Hora:</strong> 22:00 hs</li>
      </ul>
    </section>

    <!-- ===== Dónde ===== -->
    <section class="card">
       <lord-icon
    src="https://cdn.lordicon.com/tdtlrbly.json"
    trigger="loop"
    delay="2500"
    colors="primary:#e38cab,secondary:#ffd8e5">
</lord-icon>

      <ul class="meta">
        <li><strong>Lugar:</strong> Le Park</li>
        <li><strong>Dirección:</strong> La Rioja, Argentina</li>
      </ul>
      <div class="actions-center">
        <button class="btn btn-rose" type="button" onclick="openMapModal()">Ver mapa</button>
      </div>
    </section>

    <!-- ===== Confirmar asistencia ===== -->
     <?php include __DIR__ . '/rsvp_widget.php'; ?>
    
    <!-- ===== Dress Code ===== -->
    <section class="card">
      <lord-icon
          src="https://cdn.lordicon.com/dapbpshn.json"
          trigger="loop"
          delay="2000"
          colors="primary:#e38cab,secondary:#ffd8e5">
      </lord-icon>
      <div class="card-head">
        <h2 class="card-title">Dress Code</h2>
      </div>
      <p class="note">Queremos que Guada brille como nunca en su noche especial. Por eso, te pedimos con cariño que evites usar azul y rosado.</p>
      <p class="note">
        Así ella será la única en deslumbrar con esos tonos mágicos.</p>
    </section>
    
    <!-- ===== Itinerario ===== -->
    <section class="card">

      <div class="card-head"><h2 class="card-title">Momentos Especiales</h2></div>
      <div class="timeline">
        
        <details class="timeline-item">
          <summary class="timeline-summary">
            <span class="timeline-title">Recepción</span>
          </summary>
          <div class="timeline-description">
            El comienzo de una noche mágica. Risas, reencuentros y delicias para compartir mientras esperamos la gran entrada.
          </div>
        </details>

        <details class="timeline-item">
          <summary class="timeline-summary">
            <span class="timeline-title">Cena</span>
          </summary>
          <div class="timeline-description">
            Platos exquisitos pensados para disfrutar de una velada inolvidable en buena compañía.
          </div>
        </details>

        <details class="timeline-item">
          <summary class="timeline-summary">
            <span class="timeline-title">Brindis y Baile</span>
          </summary>
          <div class="timeline-description">
             Alzamos las copas por los sueños y abrimos la pista para celebrar la vida.
          </div>
        </details>
        
        <details class="timeline-item">
          <summary class="timeline-summary">
            <span class="timeline-title">Sorpresa</span>
          </summary>
          <div class="timeline-description">
             Un momento inesperado y lleno de emoción que guardaremos en el corazón.
          </div>
        </details>

        <details class="timeline-item">
          <summary class="timeline-summary">
            <span class="timeline-title">Animación y Cotillón</span>
          </summary>
          <div class="timeline-description">
             ¡Que explote la fiesta! Color, música y alegría para divertirnos como nunca.
          </div>
        </details>

        <details class="timeline-item">
          <summary class="timeline-summary">
            <span class="timeline-title">Candy Bar</span>
          </summary>
          <div class="timeline-description">
             Un rincón dulce para recargar energías.
          </div>
        </details>

        <details class="timeline-item">
          <summary class="timeline-summary">
            <span class="timeline-title">Video Fin de Fiesta</span>
          </summary>
          <div class="timeline-description">
             El broche de oro, reviviendo los mejores instantes de esta noche única antes de despedirnos.
          </div>
        </details>

      </div>
    </section>

    <!-- ===== Regalos ===== -->
    <section class="card">

      <div class="card-head"><h2 class="card-title">Regalos</h2></div>
      <p class="note">Si querés regalarme algo podes hacerlo a este alias:</p>
      
      <div class="alias-container-clean">
        <div class="alias-magic" id="aliasText">Guadaaad.s</div>
        <div style="margin-top:10px">
            <button class="btn" type="button" onclick="copyAlias()">
            <span id="copyBtnText">Copiar alias</span>
            </button>
        </div>
      </div>
      
      <p class="note" style="margin-top: 12px; font-size: 0.9rem">
        ¡Tu presencia es el mejor regalo!
      </p>
    </section>

    <!-- ===== Galería ===== -->
    <section class="card gallery-card">
      <div class="card-head"><h2 class="card-title">Book of Memories
        
      </h2></div>
      <div class="carousel-wrapper">
        <button class="carousel-nav carousel-prev" onclick="scrollCarousel(-1)" aria-label="Anterior">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 18l-6-6 6-6"/>
          </svg>
        </button>
        
        <div class="carousel-track" id="carouselTrack">
          <div class="carousel-item" onclick="openLightbox(0)">
            <img src="assets/fotos/guada1.png" alt="Guadalupe 1" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(1)">
            <img src="assets/fotos/guada2.png" alt="Guadalupe 2" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(2)">
            <img src="assets/fotos/guada3.png" alt="Guadalupe 3" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(3)">
            <img src="assets/fotos/guada4.png" alt="Guadalupe 4" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(4)">
            <img src="assets/fotos/guada5.png" alt="Guadalupe 5" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(5)">
            <img src="assets/fotos/guada6.png" alt="Guadalupe 6" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(6)">
            <img src="assets/fotos/guada7.png" alt="Guadalupe 7" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(7)">
            <img src="assets/fotos/guada8.png" alt="Guadalupe 8" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(8)">
            <img src="assets/fotos/guada9.png" alt="Guadalupe 9" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
          <div class="carousel-item" onclick="openLightbox(9)">
            <img src="assets/fotos/guada10.png" alt="Guadalupe 10" loading="lazy">
            <div class="carousel-overlay"></div>
          </div>
        </div>
        
        <button class="carousel-nav carousel-next" onclick="scrollCarousel(1)" aria-label="Siguiente">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 18l6-6-6-6"/>
          </svg>
        </button>
      </div>
      
      <div class="carousel-dots" id="carouselDots"></div>
    </section>

    <footer class="site-footer"><p>Guada XV</p></footer>
  </main>

  <!-- ========= MODAL MAPA ========= -->
  <div id="map-modal" class="modal" role="dialog" aria-modal="true">
    <div class="modal__dialog modal__dialog--map">
      <button class="modal__close" aria-label="Cerrar" onclick="closeMapModal()">×</button>
      <div class="modal__body">
        <div class="modal__header"><h3>Cómo llegar a la fiesta de Guada</h3></div>
        <iframe title="Mapa del evento" width="100%" height="260" style="border:0;border-radius:14px" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=Le+Park+La+Rioja+Argentina&hl=es&z=15&output=embed"></iframe>
        <div class="modal__actions">
          <button class="btn btn-rose" type="button" onclick="goToMaps()">Ir</button>
          <a class="btn btn-ghost" href="https://www.google.com/maps/search/?api=1&query=Le+Park+La+Rioja+Argentina" target="_blank" rel="noopener">Ver en Google Maps</a>
        </div>
      </div>
    </div>
  </div>
 <style>
    .modal { position:fixed; inset:0; background:rgba(0,0,0,.35); z-index:1050; }
    .modal[aria-hidden="true"] { display:none; }
    .modal-dialog { width:100%; height:100%; display:flex; align-items:center; justify-content:center; padding:1rem; }
    .btn-close { background:transparent; border:0; font-size:1.25rem; }
  </style>
</head>


  
  <!-- JS -->
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
  <script src="script.js"></script>
</body>
</html>
