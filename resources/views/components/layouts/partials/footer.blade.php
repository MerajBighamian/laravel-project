
<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

<script>
    // Mobile Sidebar Toggle
    const menuToggle = document.getElementById('menuToggle');
    const mobileSidebar = document.getElementById('mobileSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    menuToggle.addEventListener('click', () => {
    mobileSidebar.classList.toggle('open');
    sidebarOverlay.classList.toggle('show');
});

    sidebarOverlay.addEventListener('click', () => {
    mobileSidebar.classList.remove('open');
    sidebarOverlay.classList.remove('show');
});

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', (e) => {
    if (window.innerWidth <= 768) {
        if (!mobileSidebar.contains(e.target) && !menuToggle.contains(e.target)) {
            mobileSidebar.classList.remove('open');
            sidebarOverlay.classList.remove('show');
        }
    }
});

    // User menu dropdown
    const userMenu = document.getElementById('userMenu');
    userMenu.addEventListener('click', () => {
    // Implement dropdown functionality here
    alert('منوی کاربر باز می‌شود');
});

    // Handle window resize
    window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        mobileSidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }
});

    // Touch gestures for better mobile experience
    let startX = 0;
    let currentX = 0;

    mobileSidebar.addEventListener('touchstart', (e) => {
    startX = e.touches[0].clientX;
});

    mobileSidebar.addEventListener('touchmove', (e) => {
    currentX = e.touches[0].clientX;
});

    mobileSidebar.addEventListener('touchend', () => {
    const diff = startX - currentX;
    if (diff > 50) { // Swipe left to close
        mobileSidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }
});
</script>
</body>
</html>
