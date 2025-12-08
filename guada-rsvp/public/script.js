// ===================================
// XV Años Guadalupe - JavaScript
// Interactive Features & Functionality
// ===================================

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function () {
    initCountdown();
    initRSVPForm();
    initCopyAlias();
    initGallery();
});

// ===== COUNTDOWN TIMER =====
function initCountdown() {
    const daysEl = document.getElementById('days');
    const hoursEl = document.getElementById('hours');
    const minutesEl = document.getElementById('minutes');
    const secondsEl = document.getElementById('seconds');

    // Event date: December 18, 2025 at 21:30 (Argentina/La Rioja time)
    // Using local time - adjust if needed for timezone
    const eventDate = new Date('2025-12-18T21:30:00').getTime();

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = eventDate - now;

        // Check if event has passed
        if (distance < 0) {
            daysEl.textContent = '0';
            hoursEl.textContent = '0';
            minutesEl.textContent = '0';
            secondsEl.textContent = '0';

            // Optionally show a message
            const countdownSection = document.querySelector('.countdown-section .section-title');
            if (countdownSection) {
                countdownSection.textContent = '¡El evento ha comenzado!';
            }
            return;
        }

        // Calculate time units
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Update DOM with animation
        updateValue(daysEl, days);
        updateValue(hoursEl, hours);
        updateValue(minutesEl, minutes);
        updateValue(secondsEl, seconds);
    }

    function updateValue(element, newValue) {
        const currentValue = element.textContent;
        if (currentValue !== newValue.toString()) {
            element.style.transform = 'scale(1.1)';
            element.textContent = newValue;
            setTimeout(() => {
                element.style.transform = 'scale(1)';
            }, 200);
        }
    }

    // Update countdown every second
    updateCountdown();
    setInterval(updateCountdown, 1000);
}

// ===== RSVP FORM =====
function initRSVPForm() {
    const form = document.getElementById('rsvp-form');
    const submitBtn = document.getElementById('submit-btn');
    const messageEl = document.getElementById('form-message');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        // Clear previous errors
        clearErrors();

        // Get form values
        const nombre = document.getElementById('nombre').value.trim();
        const acompanantes = parseInt(document.getElementById('acompanantes').value);
        const saludo = document.getElementById('saludo').value.trim();
        const detalles = document.getElementById('detalles').value.trim();

        // Validate
        let hasErrors = false;

        if (!nombre) {
            showFieldError('nombre', 'El nombre es requerido');
            hasErrors = true;
        }

        if (isNaN(acompanantes) || acompanantes < 0) {
            showFieldError('acompanantes', 'Ingresá un número válido (mínimo 0)');
            hasErrors = true;
        }

        if (acompanantes > 10) {
            showFieldError('acompanantes', 'El número máximo de acompañantes es 10');
            hasErrors = true;
        }

        if (hasErrors) {
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');

        // Prepare form data
        const formData = new FormData();
        formData.append('nombre', nombre);
        formData.append('acompanantes', acompanantes);
        formData.append('saludo', saludo);
        formData.append('detalles', detalles);

        try {
            // Submit to backend
            const response = await fetch('../src/rsvp_handler.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                // Success
                showMessage('¡Gracias por confirmar tu asistencia! Nos vemos el 18 de diciembre. 💕', 'success');
                form.reset();

                // Scroll to message
                messageEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                // Error from server
                const errorMsg = data.message || 'Hubo un error al procesar tu confirmación';
                showMessage(errorMsg, 'error');

                // Show field errors if any
                if (data.errors && Array.isArray(data.errors)) {
                    data.errors.forEach(error => {
                        console.error(error);
                    });
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showMessage('No se pudo conectar con el servidor. Por favor intentá nuevamente.', 'error');
        } finally {
            // Remove loading state
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
        }
    });

    // Real-time validation
    document.getElementById('nombre').addEventListener('blur', function () {
        if (!this.value.trim()) {
            showFieldError('nombre', 'El nombre es requerido');
        } else {
            clearFieldError('nombre');
        }
    });

    document.getElementById('acompanantes').addEventListener('blur', function () {
        const value = parseInt(this.value);
        if (isNaN(value) || value < 0) {
            showFieldError('acompanantes', 'Ingresá un número válido (mínimo 0)');
        } else if (value > 10) {
            showFieldError('acompanantes', 'El número máximo es 10');
        } else {
            clearFieldError('acompanantes');
        }
    });
}

function showFieldError(fieldName, message) {
    const input = document.getElementById(fieldName);
    const errorEl = document.getElementById(fieldName + '-error');

    if (input) input.classList.add('error');
    if (errorEl) errorEl.textContent = message;
}

function clearFieldError(fieldName) {
    const input = document.getElementById(fieldName);
    const errorEl = document.getElementById(fieldName + '-error');

    if (input) input.classList.remove('error');
    if (errorEl) errorEl.textContent = '';
}

function clearErrors() {
    const errorElements = document.querySelectorAll('.form-error');
    errorElements.forEach(el => el.textContent = '');

    const inputs = document.querySelectorAll('.form-input, .form-textarea');
    inputs.forEach(input => input.classList.remove('error'));
}

function showMessage(message, type) {
    const messageEl = document.getElementById('form-message');
    messageEl.textContent = message;
    messageEl.className = 'form-message ' + type;

    // Auto-hide success message after 10 seconds
    if (type === 'success') {
        setTimeout(() => {
            messageEl.style.display = 'none';
        }, 10000);
    }
}

// ===== COPY ALIAS FEATURE =====
function initCopyAlias() {
    const copyBtn = document.getElementById('copy-btn');
    const copyBtnText = document.getElementById('copy-btn-text');
    const aliasText = document.getElementById('alias-text').textContent;

    copyBtn.addEventListener('click', async function () {
        try {
            // Modern clipboard API
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(aliasText);
                showCopyFeedback();
            } else {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = aliasText;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                document.body.appendChild(textArea);
                textArea.select();

                try {
                    document.execCommand('copy');
                    showCopyFeedback();
                } catch (err) {
                    console.error('Error copying:', err);
                    alert('No se pudo copiar. Por favor copiá manualmente: ' + aliasText);
                } finally {
                    document.body.removeChild(textArea);
                }
            }
        } catch (err) {
            console.error('Error copying:', err);
            alert('No se pudo copiar. Por favor copiá manualmente: ' + aliasText);
        }
    });

    function showCopyFeedback() {
        const originalText = copyBtnText.textContent;
        copyBtnText.textContent = '¡Copiado!';
        copyBtn.classList.add('copied');

        setTimeout(() => {
            copyBtnText.textContent = originalText;
            copyBtn.classList.remove('copied');
        }, 2000);
    }
}

// ===== GALLERY & LIGHTBOX =====
function initGallery() {
    const galleryItems = document.querySelectorAll('.gallery-item');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxClose = document.getElementById('lightbox-close');
    const lightboxPrev = document.getElementById('lightbox-prev');
    const lightboxNext = document.getElementById('lightbox-next');
    const lightboxDots = document.getElementById('lightbox-dots');

    let currentIndex = 0;
    const totalImages = galleryItems.length;

    // Create dots for navigation
    for (let i = 0; i < totalImages; i++) {
        const dot = document.createElement('div');
        dot.classList.add('lightbox-dot');
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => showImage(i));
        lightboxDots.appendChild(dot);
    }

    // Open lightbox on image click
    galleryItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            currentIndex = index;
            openLightbox();
            showImage(currentIndex);
        });
    });

    // Close lightbox
    lightboxClose.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    // Navigation
    lightboxPrev.addEventListener('click', function (e) {
        e.stopPropagation();
        currentIndex = (currentIndex - 1 + totalImages) % totalImages;
        showImage(currentIndex);
    });

    lightboxNext.addEventListener('click', function (e) {
        e.stopPropagation();
        currentIndex = (currentIndex + 1) % totalImages;
        showImage(currentIndex);
    });

    // Keyboard navigation
    document.addEventListener('keydown', function (e) {
        if (!lightbox.classList.contains('active')) return;

        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            currentIndex = (currentIndex - 1 + totalImages) % totalImages;
            showImage(currentIndex);
        } else if (e.key === 'ArrowRight') {
            currentIndex = (currentIndex + 1) % totalImages;
            showImage(currentIndex);
        }
    });

    function openLightbox() {
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }

    function showImage(index) {
        const img = galleryItems[index].querySelector('img');
        lightboxImg.src = img.src;
        lightboxImg.alt = img.alt;

        // Update dots
        const dots = lightboxDots.querySelectorAll('.lightbox-dot');
        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }
}

// ===== SMOOTH SCROLL FOR ANCHOR LINKS =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});
