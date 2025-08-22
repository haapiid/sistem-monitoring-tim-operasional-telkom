<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggler = document.getElementById('toggler');
        const bottomMenu = document.getElementById('bottomMenu');
        const arrowIcon = document.querySelector('.arrow-icon');

        // Check if elements exist before adding listeners
        if (toggler && bottomMenu && arrowIcon) {
            toggler.addEventListener('click', () => {
                const isCollapsed = bottomMenu.classList.contains('show');
                bottomMenu.classList.toggle('show');
                arrowIcon.classList.toggle('rotate', !isCollapsed);
            });
        } else {
            console.error('Some elements are missing or have incorrect IDs/classes');
        }

        document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const icon = this.querySelector('.arrow-icon');
                const target = document.querySelector(this.getAttribute('href'));

                if (target) {
                    target.addEventListener('shown.bs.collapse', () => {
                        icon.classList.remove('bi-chevron-down');
                        icon.classList.add('bi-chevron-up');
                    });
                    target.addEventListener('hidden.bs.collapse', () => {
                        icon.classList.remove('bi-chevron-up');
                        icon.classList.add('bi-chevron-down');
                    });
                }
            });
        });
    });
</script>
</body>

</html>