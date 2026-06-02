/**
 * Admin Panel Menu Handler
 * Handles mobile sidebar toggle with Livewire compatibility
 */

(function() {
    'use strict';

    function initMobileMenu() {
        const menuToggle = document.getElementById('menuToggle');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (!menuToggle || !mobileSidebar || !sidebarOverlay) {
            return;
        }

        // Toggle menu
        menuToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            mobileSidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('show');
        });

        // Close on overlay click
        sidebarOverlay.addEventListener('click', function() {
            mobileSidebar.classList.remove('open');
            sidebarOverlay.classList.remove('show');
        });

        // Close on link click
        const sidebarLinks = mobileSidebar.querySelectorAll('a');
        sidebarLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                mobileSidebar.classList.remove('open');
                sidebarOverlay.classList.remove('show');
            });
        });

        // Close when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!mobileSidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    mobileSidebar.classList.remove('open');
                    sidebarOverlay.classList.remove('show');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                mobileSidebar.classList.remove('open');
                sidebarOverlay.classList.remove('show');
            }
        });

        // Touch gestures for better mobile experience
        let startX = 0;
        let currentX = 0;

        mobileSidebar.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
        });

        mobileSidebar.addEventListener('touchmove', function(e) {
            currentX = e.touches[0].clientX;
        });

        mobileSidebar.addEventListener('touchend', function() {
            const diff = startX - currentX;
            if (diff > 50) { // Swipe left to close
                mobileSidebar.classList.remove('open');
                sidebarOverlay.classList.remove('show');
            }
        });
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMobileMenu);
    } else {
        initMobileMenu();
    }

    // Re-initialize after Livewire navigation
    document.addEventListener('livewire:navigated', initMobileMenu);

    // Re-initialize after Livewire updates (for older Livewire versions)
    document.addEventListener('livewire:load', initMobileMenu);
})();
