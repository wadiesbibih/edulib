import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle';
import { initializeAnimations, showToast, setLoadingState, animateCounter, createParticleEffect } from './animations';

// Initialiser toutes les animations au démarrage
initializeAnimations();

// Rendre les fonctions disponibles globalement si besoin
window.showToast = showToast;
window.setLoadingState = setLoadingState;
window.animateCounter = animateCounter;
window.createParticleEffect = createParticleEffect;
