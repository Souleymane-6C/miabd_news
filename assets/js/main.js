/* =====================================================================
   MGLSI News — interactions front (v1)
   ===================================================================== */
(function () {
    'use strict';

    /* --- Menu mobile --- */
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            nav.classList.toggle('open');
            toggle.classList.toggle('open');
        });
        // Ferme le menu au clic sur un lien
        nav.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                nav.classList.remove('open');
                toggle.classList.remove('open');
            });
        });
    }

    /* --- Ombre du header au défilement --- */
    var header = document.getElementById('siteHeader');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('scrolled', window.scrollY > 8);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* --- Disparition automatique du message flash --- */
    var flash = document.getElementById('flash');
    if (flash) {
        setTimeout(function () {
            flash.style.transition = 'opacity .4s, transform .4s';
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-8px)';
            setTimeout(function () { flash.remove(); }, 400);
        }, 4000);
    }
})();

/* --- Édition inline d'une catégorie (admin) --- */
function toggleCatEdit(id) {
    var item = document.getElementById('cat-edit-' + id);
    if (!item) return;
    var view = item.closest('.cat-item').querySelector('.cat-view');
    var hidden = item.hasAttribute('hidden');
    if (hidden) {
        item.removeAttribute('hidden');
        if (view) view.style.display = 'none';
        var input = item.querySelector('input[name="libelle"]');
        if (input) { input.focus(); input.select(); }
    } else {
        item.setAttribute('hidden', '');
        if (view) view.style.display = '';
    }
}
