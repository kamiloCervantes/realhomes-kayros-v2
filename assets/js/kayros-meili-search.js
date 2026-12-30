/**
 * Sugerencias del buscador del encabezado con Meilisearch.
 *
 * Reutiliza el marcado y las clases de la app (gs-label, gs-option, gs-kind…), por lo que el
 * estilo viene de portals.css. Configuración en window.KayrosMeili (ver functions.php):
 *   { url, key, index, limit, searchUrl }
 * La clave es la Search API Key pública (solo lectura). Nunca la Master/Admin Key.
 *
 * Si no hay configuración, el script no hace nada y el formulario envía la búsqueda normal de WordPress.
 */
(function () {
  'use strict';

  var cfg = window.KayrosMeili;
  if (!cfg || !cfg.url || !cfg.key || !cfg.index) return;

  var input = document.getElementById('global-q');
  var box = document.getElementById('global-suggestions');
  if (!input || !box) return;

  var form = input.form;
  var LIMIT = Math.max(1, parseInt(cfg.limit, 10) || 6);
  var DEBOUNCE_MS = 180;
  var MIN_CHARS = 2;

  // Marcas que Meilisearch coloca alrededor de las coincidencias. Se usan caracteres de control
  // para poder escapar todo el texto como HTML y reemplazar después solo las marcas.
  var PRE = '\u0001';
  var POST = '\u0002';

  var links = [];
  var active = -1;
  var timer = null;
  var controller = null;
  var seq = 0;

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  /** Escapa el texto y convierte las marcas de coincidencia en <mark>. */
  function hl(s) {
    return esc(s).split(PRE).join('<mark>').split(POST).join('</mark>');
  }

  function plain(s) {
    return String(s == null ? '' : s).split(PRE).join('').split(POST).join('');
  }

  function safeUrl(u) {
    try {
      var url = new URL(u, window.location.href);
      return /^https?:$/.test(url.protocol) ? url.href : '#';
    } catch (e) {
      return '#';
    }
  }

  function money(n) {
    n = Number(n);
    if (!isFinite(n) || n <= 0) return '';
    try {
      return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        maximumFractionDigits: 0,
      }).format(n);
    } catch (e) {
      return '$ ' + Math.round(n).toLocaleString('es-CO');
    }
  }

  function first(v) {
    return Array.isArray(v) ? v[0] || '' : v || '';
  }

  function close() {
    box.hidden = true;
    input.setAttribute('aria-expanded', 'false');
    input.removeAttribute('aria-activedescendant');
    active = -1;
  }

  function setActive(i) {
    links.forEach(function (a, n) {
      a.classList.toggle('is-active', n === i);
      a.setAttribute('aria-selected', String(n === i));
    });
    active = i;
    if (links[i]) {
      input.setAttribute('aria-activedescendant', links[i].id);
      links[i].scrollIntoView({ block: 'nearest' });
    } else {
      input.removeAttribute('aria-activedescendant');
    }
  }

  function searchPage(q) {
    // Mismos parámetros que envía el formulario del encabezado.
    var params = new URLSearchParams(new FormData(form));
    params.set('q', q);
    return form.action + '?' + params.toString();
  }

  function render(q, hits) {
    var rows = hits.map(function (h, i) {
      var f = h._formatted || {};
      var title = f.title || h.title || 'Inmueble';
      var kind = first(h.status) || first(h.type) || 'INMUEBLE';
      var meta = [first(h.type), h.city, money(h.price), h.property_id ? 'Código ' + h.property_id : '']
        .filter(Boolean)
        .join(' · ');
      return (
        '<a class="gs-option" id="gs-option-' + i + '" role="option" aria-selected="false" href="' +
        esc(safeUrl(h.url)) + '">' +
        '<span class="gs-kind">' + esc(String(kind).toUpperCase()) + '</span>' +
        '<span><b>' + hl(title) + '</b><small>' + esc(plain(meta)) + '</small></span>' +
        '<span aria-hidden="true">↗</span></a>'
      );
    });

    // Primera fila: ir a la página de resultados con el texto escrito.
    rows.unshift(
      '<a class="gs-option" id="gs-option-all" role="option" aria-selected="false" href="' +
        esc(searchPage(q)) + '">' +
        '<span class="gs-kind">BUSCAR</span>' +
        '<span><b>Ver todos los resultados para “' + esc(q) + '”</b><small>Búsqueda completa de inmuebles</small></span>' +
        '<span aria-hidden="true">↗</span></a>'
    );

    box.innerHTML =
      '<div class="gs-label">ENCUENTRA TU PRÓXIMO PASO</div>' +
      rows.join('') +
      (hits.length ? '' : '<p class="gs-empty">Sin coincidencias. Prueba con otra palabra, un barrio o un código, o pide orientación a un asesor.</p>');

    links = Array.prototype.slice.call(box.querySelectorAll('[role=option]'));
    active = -1;
    box.hidden = false;
    input.setAttribute('aria-expanded', 'true');
    input.removeAttribute('aria-activedescendant');
  }

  function query(q) {
    if (controller) controller.abort();
    controller = typeof AbortController === 'function' ? new AbortController() : null;
    var mine = ++seq;

    fetch(cfg.url.replace(/\/+$/, '') + '/indexes/' + encodeURIComponent(cfg.index) + '/search', {
      method: 'POST',
      headers: {
        Authorization: 'Bearer ' + cfg.key,
        'Content-Type': 'application/json',
      },
      signal: controller ? controller.signal : undefined,
      body: JSON.stringify({
        q: q,
        limit: LIMIT,
        attributesToRetrieve: ['id', 'title', 'url', 'type', 'status', 'city', 'price', 'property_id', 'address'],
        attributesToHighlight: ['title'],
        highlightPreTag: PRE,
        highlightPostTag: POST,
      }),
    })
      .then(function (res) {
        if (!res.ok) throw new Error('Meilisearch ' + res.status);
        return res.json();
      })
      .then(function (data) {
        if (mine !== seq) return; // llegó una respuesta más nueva
        render(q, (data && data.hits) || []);
      })
      .catch(function (err) {
        if (err && err.name === 'AbortError') return;
        // Si el buscador falla, se cierra la lista: el formulario sigue enviando la búsqueda normal.
        close();
        if (window.console) console.warn('[Kayros] Meilisearch no disponible:', err);
      });
  }

  input.setAttribute('role', 'combobox');
  input.setAttribute('aria-autocomplete', 'list');
  input.setAttribute('aria-controls', 'global-suggestions');
  input.setAttribute('aria-expanded', 'false');

  input.addEventListener('input', function () {
    var q = input.value.trim();
    clearTimeout(timer);
    if (q.length < MIN_CHARS) {
      if (controller) controller.abort();
      seq++;
      close();
      return;
    }
    timer = setTimeout(function () {
      query(q);
    }, DEBOUNCE_MS);
  });

  input.addEventListener('focus', function () {
    if (input.value.trim().length >= MIN_CHARS && links.length) {
      box.hidden = false;
      input.setAttribute('aria-expanded', 'true');
    }
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      close();
      return;
    }
    if (box.hidden || !links.length) return;
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      var n = active + (e.key === 'ArrowDown' ? 1 : -1);
      setActive(Math.max(0, Math.min(links.length - 1, n)));
    } else if (e.key === 'Enter' && active >= 0) {
      e.preventDefault();
      window.location.href = links[active].href;
    }
  });

  document.addEventListener('click', function (e) {
    if (form && !form.contains(e.target)) close();
  });
})();
