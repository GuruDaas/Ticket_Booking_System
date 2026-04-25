/* ======================
   MAIN JS
   Global Functions
====================== */

document.addEventListener('DOMContentLoaded', function () {

    // ===== Active Nav Link =====
    let currentPage = window.location.pathname.split('/').pop();
    let navLinks = document.querySelectorAll('.navbar-nav .nav-link');

    navLinks.forEach(function (link) {
        let href = link.getAttribute('href');
        if (href && href.includes(currentPage) && currentPage !== '') {
            link.classList.add('active');
        }
    });

    // ===== Auto Dismiss Alerts =====
    let alerts = document.querySelectorAll('.alert');
    if (alerts.length > 0) {
        setTimeout(function () {
            alerts.forEach(function (alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function () {
                    alert.remove();
                }, 500);
            });
        }, 4000);
    }

});