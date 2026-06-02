import './bootstrap';

function initMobileMenu() {
    document.addEventListener('click', function (e) {
        const menuToggle = e.target.closest('#menuToggle');
        const sidebarOverlay = e.target.closest('#sidebarOverlay');

        const mobileSidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (!mobileSidebar || !overlay) return;

        // Toggle menu
        if (menuToggle) {
            mobileSidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }

        // Close on overlay click
        if (sidebarOverlay) {
            mobileSidebar.classList.remove('open');
            overlay.classList.remove('show');
        }

        // Close on link click
        if (e.target.closest('#mobileSidebar a')) {
            mobileSidebar.classList.remove('open');
            overlay.classList.remove('show');
        }
    });
}

document.addEventListener('DOMContentLoaded', initMobileMenu);

// Re-initialize after Livewire navigation
document.addEventListener('livewire:navigated', initMobileMenu);

// Re-initialize after Livewire updates (for older Livewire versions)
document.addEventListener('livewire:load', initMobileMenu);
