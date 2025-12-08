<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Invitación XV Años de Guadalupe - 18 de Diciembre, 2025">
    <title>XV Años de Guadalupe</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <!-- Hero Section -->
    <section id="hero" class="hero">
        <div class="hero-content">
            <div class="hero-decoration"></div>
            <h1 class="hero-name">Guadalupe</h1>
            <p class="hero-subtitle">mis XV años</p>
            <div class="hero-decoration-bottom"></div>
        </div>
    </section>

    <!-- Countdown Section -->
    <section id="countdown" class="countdown-section">
        <div class="container">
            <h2 class="section-title">Faltan</h2>
            <div class="countdown-timer">
                <div class="countdown-item">
                    <span class="countdown-value" id="days">0</span>
                    <span class="countdown-label">días</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-value" id="hours">0</span>
                    <span class="countdown-label">horas</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-value" id="minutes">0</span>
                    <span class="countdown-label">min</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-value" id="seconds">0</span>
                    <span class="countdown-label">seg</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Details Section -->
    <section id="event-details" class="event-details">
        <div class="container">
            <div class="detail-card">
                <h2 class="detail-title">Cuando</h2>
                <p class="detail-date">Jueves, 18 de Diciembre de 2025</p>
                <p class="detail-time">21:30 hs.</p>
            </div>
            
            <div class="detail-card">
                <h2 class="detail-title">
                    <svg class="location-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    Donde
                </h2>
                <p class="detail-location">Le Park</p>
                <p class="detail-address">La Rioja, Argentina</p>
                <a href="https://www.google.com/maps/search/?api=1&query=Le+Park+La+Rioja+Argentina" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="btn btn-primary">
                    Ver en mapa
                </a>
            </div>
        </div>
    </section>

    <!-- RSVP Form Section -->
    <section id="rsvp" class="rsvp-section">
        <div class="container">
            <h2 class="section-title">Confirmar tu Asistencia</h2>
            <p class="section-subtitle">Por favor completá el formulario para confirmar tu presencia</p>
            
            <form id="rsvp-form" class="rsvp-form">
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        class="form-input" 
                        placeholder="Tu nombre completo"
                        required
                        maxlength="150">
                    <span class="form-error" id="nombre-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="acompanantes" class="form-label">Acompañantes <span class="required">*</span></label>
                    <input 
                        type="number" 
                        id="acompanantes" 
                        name="acompanantes" 
                        class="form-input" 
                        placeholder="0"
                        value="0"
                        min="0"
                        max="10"
                        required>
                    <span class="form-help">Número de personas que te acompañan</span>
                    <span class="form-error" id="acompanantes-error"></span>
                </div>
                
                <div class="form-group">
                    <label for="saludo" class="form-label">Saludo para Guada</label>
                    <textarea 
                        id="saludo" 
                        name="saludo" 
                        class="form-textarea" 
                        placeholder="Dejale un mensaje a Guadalupe..."
                        rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="detalles" class="form-label">Detalles</label>
                    <textarea 
                        id="detalles" 
                        name="detalles" 
                        class="form-textarea" 
                        placeholder="Alergias, Celíaco, u otra consideración especial..."
                        rows="3"></textarea>
                </div>
                
                <div class="form-message" id="form-message"></div>
                
                <button type="submit" class="btn btn-primary btn-large" id="submit-btn">
                    <span class="btn-text">Confirmar Asistencia</span>
                    <span class="btn-loader"></span>
                </button>
            </form>
        </div>
    </section>

    <!-- Itinerary Section -->
    <section id="itinerary" class="itinerary-section">
        <div class="container">
            <h2 class="section-title">Itinerario</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-icon">🎊</div>
                    <div class="timeline-content">
                        <h3 class="timeline-title">Recepción</h3>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">🍽️</div>
                    <div class="timeline-content">
                        <h3 class="timeline-title">Cena</h3>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">🥂</div>
                    <div class="timeline-content">
                        <h3 class="timeline-title">Brindis</h3>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">💃</div>
                    <div class="timeline-content">
                        <h3 class="timeline-title">Baile</h3>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">🍰</div>
                    <div class="timeline-content">
                        <h3 class="timeline-title">Dulces</h3>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">👋</div>
                    <div class="timeline-content">
                        <h3 class="timeline-title">Despedida</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gift Registry Section -->
    <section id="regalos" class="gift-section">
        <div class="container">
            <h2 class="section-title">Regalos</h2>
            <p class="gift-text">Si deseás hacerme un regalo, podés colaborar con este CBU/Alias:</p>
            <div class="alias-container">
                <div class="alias-display" id="alias-text">Guaaaad.s</div>
                <button type="button" class="btn btn-secondary" id="copy-btn">
                    <span class="btn-icon">📋</span>
                    <span class="btn-text" id="copy-btn-text">Copiar Alias</span>
                </button>
            </div>
            <p class="gift-note">¡Tu presencia es el mejor regalo!</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="galeria" class="gallery-section">
        <div class="container">
            <h2 class="section-title">Galería</h2>
            <div class="gallery-grid">
                <div class="gallery-item" data-index="0">
                    <img src="../assets/fotos/guada1.png" alt="Guadalupe fotografía 1" loading="lazy">
                </div>
                <div class="gallery-item" data-index="1">
                    <img src="../assets/fotos/guada2.png" alt="Guadalupe fotografía 2" loading="lazy">
                </div>
                <div class="gallery-item" data-index="2">
                    <img src="../assets/fotos/guada3.png" alt="Guadalupe fotografía 3" loading="lazy">
                </div>
                <div class="gallery-item" data-index="3">
                    <img src="../assets/fotos/guada4.png" alt="Guadalupe fotografía 4" loading="lazy">
                </div>
                <div class="gallery-item" data-index="4">
                    <img src="../assets/fotos/guada5.png" alt="Guadalupe fotografía 5" loading="lazy">
                </div>
                <div class="gallery-item" data-index="5">
                    <img src="../assets/fotos/guada6.png" alt="Guadalupe fotografía 6" loading="lazy">
                </div>
                <div class="gallery-item" data-index="6">
                    <img src="../assets/fotos/guada7.png" alt="Guadalupe fotografía 7" loading="lazy">
                </div>
                <div class="gallery-item" data-index="7">
                    <img src="../assets/fotos/guada8.png" alt="Guadalupe fotografía 8" loading="lazy">
                </div>
                <div class="gallery-item" data-index="8">
                    <img src="../assets/fotos/guada9.png" alt="Guadalupe fotografía 9" loading="lazy">
                </div>
                <div class="gallery-item" data-index="9">
                    <img src="../assets/fotos/guada10.png" alt="Guadalupe fotografía 10" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox">
        <button class="lightbox-close" id="lightbox-close">&times;</button>
        <button class="lightbox-prev" id="lightbox-prev">‹</button>
        <button class="lightbox-next" id="lightbox-next">›</button>
        <div class="lightbox-content">
            <img src="" alt="Imagen ampliada" id="lightbox-img">
        </div>
        <div class="lightbox-dots" id="lightbox-dots"></div>
    </div>

    <script src="script.js"></script>
</body>
</html>