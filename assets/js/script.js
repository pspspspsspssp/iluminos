document.addEventListener('DOMContentLoaded', function () {
    const burgerMenu = document.getElementById('burgerMenu');
    const menuLinks = document.getElementById('menuLinks');

    function toggleMenu() {
        burgerMenu.classList.toggle('active');
        menuLinks.classList.toggle('active');

        if (menuLinks.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }

    burgerMenu.addEventListener('click', toggleMenu);

    menuLinks.addEventListener('click', function (e) {
        if (e.target.classList.contains('link') && window.innerWidth <= 768) {
            toggleMenu();
        }
    });

    document.addEventListener('click', function (e) {
        if (window.innerWidth <= 768 &&
            menuLinks.classList.contains('active') &&
            !menuLinks.contains(e.target) &&
            !burgerMenu.contains(e.target)) {
            toggleMenu();
        }
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            burgerMenu.classList.remove('active');
            menuLinks.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
});