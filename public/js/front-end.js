        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobileMenu');

            if (mobileMenuToggle && mobileMenu) {
                mobileMenuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    if (mobileMenu.style.display === 'none' || mobileMenu.style.display === '') {
                        mobileMenu.style.display = 'block';
                        mobileMenu.classList.add('show');
                        this.querySelector('i').classList.remove('bi-list');
                        this.querySelector('i').classList.add('bi-x');
                    } else {
                        mobileMenu.style.display = 'none';
                        mobileMenu.classList.remove('show');
                        this.querySelector('i').classList.remove('bi-x');
                        this.querySelector('i').classList.add('bi-list');
                    }
                });

                // Close mobile menu when clicking on links
                const mobileMenuLinks = mobileMenu.querySelectorAll('a');
                mobileMenuLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.style.display = 'none';
                        mobileMenu.classList.remove('show');
                        mobileMenuToggle.querySelector('i').classList.remove('bi-x');
                        mobileMenuToggle.querySelector('i').classList.add('bi-list');
                    });
                });

                // Close menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (!mobileMenuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                        mobileMenu.style.display = 'none';
                        mobileMenu.classList.remove('show');
                        mobileMenuToggle.querySelector('i').classList.remove('bi-x');
                        mobileMenuToggle.querySelector('i').classList.add('bi-list');
                    }
                });
            }
        });
