/**
 * Animations et Effets Interactifs
 * Gère les transitions, hover effects et interactions utilisateur
 */

// ============================================
// 1. INTERSECTION OBSERVER - Animations au scroll
// ============================================
export function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observer tous les éléments avec la classe 'scroll-animate'
    document.querySelectorAll('.scroll-animate').forEach(el => {
        observer.observe(el);
    });
}

// ============================================
// 2. SMOOTH SCROLL & PAGE TRANSITIONS
// ============================================
export function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// ============================================
// 3. HOVER EFFECTS - Animations au survol
// ============================================
export function initHoverEffects() {
    const hoverElements = document.querySelectorAll('[data-hover]');
    
    hoverElements.forEach(el => {
        el.addEventListener('mouseenter', function() {
            this.classList.add('hover-active');
        });
        
        el.addEventListener('mouseleave', function() {
            this.classList.remove('hover-active');
        });
    });
}

// ============================================
// 4. RIPPLE EFFECT - Effet Material Design
// ============================================
export function initRippleEffect() {
    document.querySelectorAll('[data-ripple]').forEach(button => {
        button.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            const ripple = document.createElement('span');
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
}

// ============================================
// 5. MODAL & DROPDOWN ANIMATIONS
// ============================================
export function initModals() {
    // Ouverture modale
    document.querySelectorAll('[data-modal-trigger]').forEach(trigger => {
        trigger.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal-trigger');
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('modal-open');
                modal.style.display = 'flex';
            }
        });
    });

    // Fermeture modale
    document.querySelectorAll('[data-modal-close]').forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            const modal = this.closest('[data-modal]');
            if (modal) {
                modal.classList.remove('modal-open');
                setTimeout(() => modal.style.display = 'none', 300);
            }
        });
    });

    // Fermeture au clic en dehors
    document.querySelectorAll('[data-modal]').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('modal-open');
                setTimeout(() => this.style.display = 'none', 300);
            }
        });
    });
}

// ============================================
// 6. DROPDOWN MENU
// ============================================
export function initDropdowns() {
    document.querySelectorAll('[data-dropdown-toggle]').forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            const menu = this.nextElementSibling;
            if (menu && menu.hasAttribute('data-dropdown-menu')) {
                menu.classList.toggle('dropdown-open');
            }
        });
    });

    // Fermer au clic en dehors
    document.addEventListener('click', function(e) {
        if (!e.target.closest('[data-dropdown-toggle]') && 
            !e.target.closest('[data-dropdown-menu]')) {
            document.querySelectorAll('[data-dropdown-menu]').forEach(menu => {
                menu.classList.remove('dropdown-open');
            });
        }
    });
}

// ============================================
// 7. TOAST NOTIFICATIONS
// ============================================
export function showToast(message, type = 'info', duration = 3000) {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type} animate-slide-in`;
    toast.textContent = message;
    
    toastContainer.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('animate-slide-out');
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'fixed top-4 right-4 z-50 space-y-3 flex flex-col';
    document.body.appendChild(container);
    return container;
}

// ============================================
// 8. LOADING STATE
// ============================================
export function setLoadingState(element, isLoading = true) {
    if (isLoading) {
        element.disabled = true;
        element.classList.add('opacity-60', 'cursor-not-allowed');
        element.innerHTML = '<span class="inline-block animate-spin">⚙️</span> Chargement...';
    } else {
        element.disabled = false;
        element.classList.remove('opacity-60', 'cursor-not-allowed');
    }
}

// ============================================
// 9. COUNTER ANIMATION
// ============================================
export function animateCounter(element, targetNumber, duration = 2000) {
    const startNumber = parseInt(element.textContent) || 0;
    const increment = (targetNumber - startNumber) / (duration / 16);
    let currentNumber = startNumber;

    const counter = setInterval(() => {
        currentNumber += increment;
        if (currentNumber >= targetNumber) {
            element.textContent = targetNumber;
            clearInterval(counter);
        } else {
            element.textContent = Math.floor(currentNumber);
        }
    }, 16);
}

// ============================================
// 10. PARTICLE EFFECT
// ============================================
export function createParticleEffect(x, y, color = '#3498db') {
    const particles = [];
    for (let i = 0; i < 10; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = x + 'px';
        particle.style.top = y + 'px';
        particle.style.backgroundColor = color;
        document.body.appendChild(particle);

        const angle = (Math.PI * 2 * i) / 10;
        const velocity = {
            x: Math.cos(angle) * (Math.random() + 5),
            y: Math.sin(angle) * (Math.random() + 5)
        };

        particles.push({ element: particle, velocity, x, y });
    }

    // Animation des particules
    let frame = 0;
    const animate = setInterval(() => {
        frame++;
        particles.forEach(p => {
            p.x += p.velocity.x;
            p.y += p.velocity.y;
            p.velocity.y += 0.2; // Gravité

            p.element.style.transform = `translate(${p.x}px, ${p.y}px)`;
            p.element.style.opacity = 1 - frame / 30;
        });

        if (frame > 30) {
            clearInterval(animate);
            particles.forEach(p => p.element.remove());
        }
    }, 16);
}

// ============================================
// 11. PAGE TRANSITION
// ============================================
export function initPageTransitions() {
    document.querySelectorAll('a:not([href^="#"]):not([target="_blank"])').forEach(link => {
        link.addEventListener('click', function(e) {
            // Ne pas intercepter les liens spéciaux
            if (this.hasAttribute('data-no-transition')) return;

            const href = this.getAttribute('href');
            if (href && !href.startsWith('javascript:')) {
                e.preventDefault();
                animatePageTransition(href);
            }
        });
    });
}

function animatePageTransition(href) {
    const transition = document.createElement('div');
    transition.className = 'page-transition';
    document.body.appendChild(transition);

    setTimeout(() => {
        window.location.href = href;
    }, 500);
}

// ============================================
// 12. INITIALIZATION
// ============================================
export function initializeAnimations() {
    // Attendre que le DOM soit complètement chargé
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupAnimations);
    } else {
        setupAnimations();
    }
}

function setupAnimations() {
    initScrollAnimations();
    initSmoothScroll();
    initHoverEffects();
    initRippleEffect();
    initModals();
    initDropdowns();
    initPageTransitions();

    console.log('✨ Animations initialisées avec succès!');
}

// Export pour utilisation directe si nécessaire
export default {
    initScrollAnimations,
    initSmoothScroll,
    initHoverEffects,
    initRippleEffect,
    initModals,
    initDropdowns,
    showToast,
    setLoadingState,
    animateCounter,
    createParticleEffect,
    initPageTransitions,
    initializeAnimations
};
