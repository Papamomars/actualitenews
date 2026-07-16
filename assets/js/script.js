// Gestion du menu "burger" sur mobile
document.addEventListener('DOMContentLoaded', function () {
    const burger = document.getElementById('burger');
    const tabsInner = document.querySelector('.tabs-inner');

    if (burger && tabsInner) {
        burger.addEventListener('click', function () {
            tabsInner.classList.toggle('open');
        });

        // Ferme le menu automatiquement quand on clique sur un onglet
        document.querySelectorAll('.tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                tabsInner.classList.remove('open');
            });
        });
    }
});
