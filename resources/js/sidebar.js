document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.dropdown-submenu > a').forEach(function(element) {
        element.addEventListener('click', function(e) {
            e.stopPropagation();
            let nextEl = this.nextElementSibling;
            if (nextEl && nextEl.classList.contains('dropdown-menu')) {
                e.preventDefault();
                nextEl.classList.toggle('show');
            }
        });
    });

    document.querySelectorAll('.dropdown').forEach(function(dropdown) {
        dropdown.addEventListener('hidden.bs.dropdown', function() {
            let submenus = dropdown.querySelectorAll('.dropdown-menu.show');
            submenus.forEach(function(submenu) {
                submenu.classList.remove('show');
            });
        });
    });
});
