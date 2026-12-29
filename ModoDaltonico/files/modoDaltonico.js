/**
 * Modo Daltónico - comportamiento del botón flotante.
 *
 * CSP: sin código inline. La configuración llega en el atributo
 * data-config del propio <script> y se expone en window.ModoDaltonicoConfig.
 * El estado se guarda solo en localStorage (RF8).
 */
(function modoDaltonico(window, document) {
  'use strict';

  const STORAGE_ACTIVE = 'md_active';
  const STORAGE_MODE = 'md_mode';
  const MODES = ['protanopia', 'deuteranopia', 'tritanopia'];

  /*
   * Matrices de daltonización (RGB lineal): M = I + E·(I − S), con S la
   * simulación de Machado et al. (2009) y E la redistribución del error.
   * Cada fila suma 1: el blanco y los grises no cambian (textos legibles).
   */
  const MATRICES = {
    protanopia: '1 0 0 0 0 '
      + '0.478897 0.476911 0.044192 0 0 '
      + '0.597282 -0.688692 1.091410 0 0 '
      + '0 0 0 1 0',
    deuteranopia: '1 0 0 0 0 '
      + '0.162790 0.725047 0.112165 0 0 '
      + '0.454695 -0.645392 1.190697 0 0 '
      + '0 0 0 1 0',
    tritanopia: '0.741159 -0.407208 0.666049 0 0 '
      + '0.075098 0.585234 0.339668 0 0 '
      + '0 0 1 0 0 '
      + '0 0 0 1 0',
  };

  const DEFAULTS = {
    initialActive: false,
    contrastType: 'protanopia',
    toggleUrl: '',
    toggleToken: '',
    activeLabel: 'Color blind mode on',
    inactiveLabel: 'Color blind mode off',
    strings: {
      nombre: 'Color Blind Mode',
      indicador_activo: 'Color blind mode active',
      tipo_contraste: 'Contrast type',
      ayuda_boton: 'Turn color blind mode on or off',
      protanopia: 'Protanopia',
      deuteranopia: 'Deuteranopia',
      tritanopia: 'Tritanopia',
    },
  };

  const scriptEl = document.currentScript
    || document.getElementById('modo-daltonico-script');

  function readConfig() {
    let parsed = {};
    try {
      parsed = JSON.parse((scriptEl && scriptEl.dataset.config) || '{}');
    } catch (e) {
      parsed = {};
    }
    const config = { ...DEFAULTS, ...parsed };
    config.strings = { ...DEFAULTS.strings, ...(parsed.strings || {}) };
    return config;
  }

  const config = readConfig();
  window.ModoDaltonicoConfig = config;

  function sanitizeMode(mode) {
    return MODES.indexOf(mode) !== -1 ? mode : MODES[0];
  }

  /* localStorage puede fallar (modo privado, cuotas): nunca romper la página. */
  const storage = {
    get(key) {
      try {
        return window.localStorage.getItem(key);
      } catch (e) {
        return null;
      }
    },
    set(key, value) {
      try {
        window.localStorage.setItem(key, value);
      } catch (e) {
        // Sin persistencia: el modo funciona igual en esta página.
      }
    },
  };

  const state = {
    active: false,
    mode: sanitizeMode(config.contrastType),
  };

  const ui = {};

  function loadState() {
    const storedActive = storage.get(STORAGE_ACTIVE);
    if (storedActive === null) {
      state.active = Boolean(config.initialActive);
      storage.set(STORAGE_ACTIVE, state.active ? '1' : '0');
    } else {
      state.active = storedActive === '1';
    }

    const storedMode = storage.get(STORAGE_MODE);
    state.mode = sanitizeMode(storedMode || config.contrastType);
    if (storedMode === null) {
      storage.set(STORAGE_MODE, state.mode);
    }
  }

  function injectFilters() {
    if (document.getElementById('md-svg-defs')) {
      return;
    }
    const svgNs = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(svgNs, 'svg');
    svg.setAttribute('id', 'md-svg-defs');
    svg.setAttribute('class', 'md-svg-defs');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');

    const defs = document.createElementNS(svgNs, 'defs');
    MODES.forEach((mode) => {
      const filter = document.createElementNS(svgNs, 'filter');
      filter.setAttribute('id', `md-filter-${mode}`);
      filter.setAttribute('color-interpolation-filters', 'linearRGB');
      const matrix = document.createElementNS(svgNs, 'feColorMatrix');
      matrix.setAttribute('type', 'matrix');
      matrix.setAttribute('values', MATRICES[mode]);
      filter.appendChild(matrix);
      defs.appendChild(filter);
    });
    svg.appendChild(defs);
    document.body.appendChild(svg);
  }

  function applyState() {
    const root = document.documentElement;
    MODES.forEach((mode) => root.classList.remove(`md-mode-${mode}`));
    root.classList.add(`md-mode-${state.mode}`);
    root.classList.toggle('md-active', state.active);

    if (!ui.toggle) {
      return;
    }
    const label = state.active ? config.activeLabel : config.inactiveLabel;
    ui.toggle.setAttribute('aria-pressed', state.active ? 'true' : 'false');
    ui.toggle.setAttribute('title', `${label} - ${config.strings.ayuda_boton}`);
    ui.toggleText.textContent = label;
    ui.select.value = state.mode;
    ui.badge.textContent = `${config.strings.indicador_activo}: ${config.strings[state.mode]}`;
    ui.badge.hidden = !state.active;
  }

  function notifyServer() {
    if (!config.toggleUrl || !window.fetch || !window.FormData) {
      return;
    }
    const body = new window.FormData();
    body.append('activo', state.active ? 'on' : 'off');
    body.append('plugin_ModoDaltonico_toggle_token', config.toggleToken);
    window.fetch(config.toggleUrl, {
      method: 'POST',
      body,
      credentials: 'same-origin',
    }).catch(() => {
      // El servidor no es necesario: el estado ya está en localStorage.
    });
  }

  function toggleActive() {
    state.active = !state.active;
    storage.set(STORAGE_ACTIVE, state.active ? '1' : '0');
    applyState();
    notifyServer();
  }

  function setMode(mode) {
    state.mode = sanitizeMode(mode);
    storage.set(STORAGE_MODE, state.mode);
    applyState();
  }

  function buildWidget() {
    const widget = document.createElement('div');
    widget.className = 'md-widget';
    widget.id = 'md-widget';
    widget.setAttribute('role', 'region');
    widget.setAttribute('aria-label', config.strings.nombre);

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'md-toggle';
    toggle.id = 'md-toggle';
    const icon = document.createElement('span');
    icon.setAttribute('aria-hidden', 'true');
    icon.textContent = '\u25D0';
    const toggleText = document.createElement('span');
    toggleText.className = 'md-sr-only';
    toggle.appendChild(icon);
    toggle.appendChild(toggleText);

    const selectLabel = document.createElement('label');
    selectLabel.className = 'md-sr-only';
    selectLabel.htmlFor = 'md-select';
    selectLabel.textContent = config.strings.tipo_contraste;

    const select = document.createElement('select');
    select.className = 'md-select';
    select.id = 'md-select';
    select.title = config.strings.tipo_contraste;
    MODES.forEach((mode) => {
      const option = document.createElement('option');
      option.value = mode;
      option.textContent = config.strings[mode];
      select.appendChild(option);
    });

    const badge = document.createElement('span');
    badge.className = 'md-badge';
    badge.id = 'md-badge';
    badge.setAttribute('role', 'status');
    badge.setAttribute('aria-live', 'polite');

    widget.appendChild(toggle);
    widget.appendChild(selectLabel);
    widget.appendChild(select);
    widget.appendChild(badge);
    document.body.appendChild(widget);

    toggle.addEventListener('click', toggleActive);
    select.addEventListener('change', (event) => setMode(event.target.value));

    Object.assign(ui, {
      toggle, toggleText, select, badge,
    });
  }

  /* Sincroniza otras pestañas abiertas (RF8). */
  function onStorage(event) {
    if (event.key === STORAGE_ACTIVE) {
      state.active = event.newValue === '1';
      applyState();
    } else if (event.key === STORAGE_MODE) {
      state.mode = sanitizeMode(event.newValue);
      applyState();
    }
  }

  function init() {
    try {
      injectFilters();
      buildWidget();
      document.documentElement.classList.add('md-ready');
      applyState();
      window.addEventListener('storage', onStorage);
    } catch (e) {
      // Fallback seguro (CNF3): quitar cualquier efecto parcial.
      document.documentElement.classList.remove('md-active', 'md-ready');
    }
  }

  window.ModoDaltonico = {
    toggleActive,
    setMode,
    getState: () => ({ ...state }),
  };

  // Aplicar el estado guardado lo antes posible (evita parpadeo); los
  // filtros SVG y el widget se crean cuando el <body> está disponible.
  loadState();
  try {
    applyState();
  } catch (e) {
    // Ignorado: init() reintenta.
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
}(window, document));
