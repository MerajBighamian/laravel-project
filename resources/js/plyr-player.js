import Plyr from 'plyr';
import 'plyr/dist/plyr.css';

// Expose Plyr to global scope so inline scripts can access it
window.Plyr = Plyr;

// Optionally provide a helper to initialize a Plyr instance
window.initializePlyr = function(selector = '#courseVideo') {
    const el = document.querySelector(selector);
    if (!el) return null;
    try {
        return new Plyr(el);
    } catch (e) {
        console.error('Failed to initialize Plyr', e);
        return null;
    }
};

// If DOM already loaded, initialize automatically on #courseVideo
if (document.readyState === 'complete' || document.readyState === 'interactive') {
    setTimeout(() => {
        if (document.querySelector('#courseVideo')) {
            window.initializePlyr();
        }
    }, 50);
} else {
    document.addEventListener('DOMContentLoaded', () => {
        if (document.querySelector('#courseVideo')) {
            window.initializePlyr();
        }
    });
}
