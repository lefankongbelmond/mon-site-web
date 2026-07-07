/**
 * ARAILD — Script du back-office
 */
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    var toggle = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('adminSidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!window.confirm(el.dataset.confirm || 'Confirmer cette action ?')) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll('input[type="file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            var label = input.closest('.form-file') ? input.closest('.form-file').querySelector('.file-name') : null;
            if (label) {
                label.textContent = input.files.length ? input.files[0].name : 'Aucun fichier sélectionné';
            }
        });
    });
});
