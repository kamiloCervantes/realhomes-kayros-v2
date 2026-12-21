/* Interacciones mínimas del encabezado (fase 1). La búsqueda, favoritos y comparador se portan en fases siguientes. */
(function () {
  'use strict';
  var toggle = document.querySelector('.menu-toggle');
  var menu = document.getElementById('mobile-menu');
  if (!toggle || !menu) return;
  toggle.addEventListener('click', function () {
    var open = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!open));
    toggle.setAttribute('aria-label', open ? 'Abrir menú' : 'Cerrar menú');
    menu.hidden = open;
  });
})();
