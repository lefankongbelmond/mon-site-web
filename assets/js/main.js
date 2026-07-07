/**
 * ARAILD — Script principal du site public
 */
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /* ---------- Header sticky au scroll ---------- */
    var header = document.querySelector('.site-header');
    function toggleHeaderScroll() {
        if (!header) return;
        if (window.scrollY > 40) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }
    toggleHeaderScroll();
    window.addEventListener('scroll', toggleHeaderScroll, { passive: true });

    /* ---------- Menu mobile ---------- */
    var navToggle = document.querySelector('.nav-toggle');
    var navMenu = document.querySelector('.nav-menu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            var isOpen = navMenu.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
    document.querySelectorAll('.has-dropdown > a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                link.parentElement.classList.toggle('open');
            }
        });
    });

    /* ---------- Scroll reveal (fallback léger sans dépendance) ---------- */
    var revealTargets = document.querySelectorAll('[data-aos]');
    if ('IntersectionObserver' in window && revealTargets.length) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                    entry.target.style.transitionDelay = (entry.target.dataset.aosDelay || 0) + 'ms';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        revealTargets.forEach(function (el) { observer.observe(el); });
    } else {
        revealTargets.forEach(function (el) { el.classList.add('aos-animate'); });
    }

    /* ---------- Compteurs animés (CountUp maison) ---------- */
    var counters = document.querySelectorAll('.counter');
    if (counters.length) {
        var counterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) { counterObserver.observe(el); });
    }

    function animateCounter(el) {
        var target = parseInt(el.dataset.target || el.textContent, 10) || 0;
        var duration = 1800;
        var start = null;

        function step(timestamp) {
            if (!start) start = timestamp;
            var progress = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString('fr-FR');
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString('fr-FR');
            }
        }
        window.requestAnimationFrame(step);
    }

    /* ---------- Carrousel partenaires (duplication pour boucle infinie) ---------- */
    var track = document.querySelector('.partners-track .track-inner');
    if (track && track.children.length) {
        track.innerHTML += track.innerHTML;
    }

    /* ---------- Validation légère des formulaires ---------- */
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var valid = true;
            form.querySelectorAll('[required]').forEach(function (field) {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            if (!valid) {
                e.preventDefault();
            }
        });
    });

    /* ---------- Nom de fichier affiché sur les champs upload ---------- */
    document.querySelectorAll('input[type="file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            var label = input.closest('.form-file') ? input.closest('.form-file').querySelector('.file-name') : null;
            if (label) {
                label.textContent = input.files.length ? input.files[0].name : 'Aucun fichier sélectionné';
            }
        });
    });
});
