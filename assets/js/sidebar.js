document.addEventListener('DOMContentLoaded', function() {
    const sideNav = document.getElementById('sideNav');
    const sideNavToggle = document.getElementById('sideNavToggle');
    if (sideNav && sideNavToggle) {
        sideNavToggle.addEventListener('click', function() {
            sideNav.classList.toggle('show');
        });
    }
});