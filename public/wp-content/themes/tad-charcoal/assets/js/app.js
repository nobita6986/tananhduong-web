(() => {
  'use strict';

  const site = window.TAD_SITE || {};
  const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));

  /* -----------------------------------------------------------------------
   * 0. Theme Skin Switcher (5 Curated Palettes — Works on ALL pages)
   * ----------------------------------------------------------------------- */
  const SKIN_KEY = 'tad_theme_skin';
  const skinPicker = document.getElementById('tad-skin-picker');
  const skinTrigger = document.getElementById('tad-skin-trigger');
  const skinMenu = document.getElementById('tad-skin-menu');
  const skinActiveDots = document.getElementById('tad-skin-active-dots');

  if (skinPicker && skinTrigger && skinMenu) {
    const skinOpts = [...skinMenu.querySelectorAll('[data-skin-opt]')];
    const applySkin = (skin, save = true) => {
      const valid = skinOpts.some(b => b.dataset.skinOpt === skin) ? skin : 'tad';
      document.documentElement.setAttribute('data-skin', valid);
      if (save) {
        try { localStorage.setItem(SKIN_KEY, valid); } catch (e) {}
      }
      skinOpts.forEach(btn => {
        const active = btn.dataset.skinOpt === valid;
        btn.setAttribute('aria-checked', String(active));
        btn.classList.toggle('is-selected', active);
        if (active && skinActiveDots) {
          const dots = btn.querySelector('.tad-skin-dots');
          if (dots) skinActiveDots.innerHTML = dots.innerHTML;
        }
      });
    };

    const savedSkin = (() => {
      try { return localStorage.getItem(SKIN_KEY) || 'tad'; } catch (e) { return 'tad'; }
    })();
    applySkin(savedSkin, false);

    const setSkinMenu = open => {
      skinMenu.hidden = !open;
      skinTrigger.setAttribute('aria-expanded', String(open));
      skinPicker.classList.toggle('is-open', open);
    };

    skinTrigger.addEventListener('click', e => {
      e.stopPropagation();
      setSkinMenu(skinMenu.hidden);
    });
    skinOpts.forEach(btn => {
      btn.addEventListener('click', () => {
        applySkin(btn.dataset.skinOpt, true);
        setSkinMenu(false);
      });
    });
    document.addEventListener('click', e => {
      if (!skinMenu.hidden && !skinPicker.contains(e.target)) setSkinMenu(false);
    });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && !skinMenu.hidden) {
        setSkinMenu(false);
        skinTrigger.focus();
      }
    });
  }

  /* -----------------------------------------------------------------------
   * 1. Slide-in Sidebar Menu (Works on ALL pages: front-page, single, archive)
   * ----------------------------------------------------------------------- */
  const menuToggle = document.getElementById('menu-toggle');
  const sidebar = document.getElementById('site-sidebar');
  const sidebarBackdrop = document.getElementById('sidebar-backdrop');
  const background = [...document.querySelectorAll('main, footer, .site-header .brand, .header-contact')];
  let menuOpen = false;

  function setMenu(open) {
    if (!sidebar || !menuToggle || !sidebarBackdrop) return;
    if (open && sidebar.hidden) {
      sidebar.hidden = false;
      sidebarBackdrop.hidden = false;
      void sidebar.offsetWidth;
    }
    menuOpen = open;
    document.body.classList.toggle('is-menu-open', open);
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
    sidebar.setAttribute('aria-hidden', String(!open));
    sidebar.inert = !open;
    background.forEach(el => { el.inert = open; });
    if (open) {
      const firstLink = sidebar.querySelector('a');
      if (firstLink) firstLink.focus({ preventScroll: true });
    } else {
      menuToggle.focus({ preventScroll: true });
    }
  }

  if (menuToggle && sidebar && sidebarBackdrop) {
    menuToggle.addEventListener('click', () => setMenu(!menuOpen));
    sidebarBackdrop.addEventListener('click', () => setMenu(false));
    sidebar.addEventListener('click', e => { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', e => {
      if (!menuOpen) return;
      if (e.key === 'Escape') { e.preventDefault(); setMenu(false); return; }
      if (e.key === 'Tab') {
        const focusable = [menuToggle, ...sidebar.querySelectorAll('a,button')];
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
  }

  /* -----------------------------------------------------------------------
   * 2. Front-Page Interactive Showcase (Wheel, Category Filter, Carousel, Modal)
   * ----------------------------------------------------------------------- */
  const wheel = document.getElementById('wheel');
  const stage = document.querySelector('.stage');
  const header = document.querySelector('.site-header');
  const wheelLabels = document.querySelector('.wheel-labels');
  const track = document.getElementById('listing-track');
  const details = document.getElementById('details');
  const priceHub = document.getElementById('price-hub');
  const pager = document.getElementById('pager');
  const dialog = document.getElementById('property-dialog');
  const allProducts = Array.isArray(site.products) ? site.products : [];

  if (!wheel || !track || !details || !priceHub || !dialog || !allProducts.length) {
    return;
  }

  const dialogSurface = dialog.querySelector('.dialog-surface');
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const centerRoomLabel = document.getElementById('center-room-label');
  const labelShell = document.getElementById('circle-shell');
  const labelMeasure = document.createElement('canvas').getContext('2d');
  const iconsBase = site.iconsBase || '';
  const icon = name => '<img class="inline-icon" src="' + escapeHtml(iconsBase + name + '.svg') + '" alt="" width="16" height="16" aria-hidden="true">';

  let activeCategory = 'all';
  let filteredProducts = allProducts.slice();
  let selectedProduct = allProducts[0];

  /* Notch cutout on details card */
  let roomNotchSize = '';
  function capsulePath(x, y, width, height) {
    const r = height / 2;
    return 'M' + (x + r) + ' ' + y + 'H' + (x + width - r) + 'A' + r + ' ' + r + ' 0 0 1 ' + (x + width) + ' ' + (y + r) + 'V' + (y + height - r) + 'A' + r + ' ' + r + ' 0 0 1 ' + (x + width - r) + ' ' + (y + height) + 'H' + (x + r) + 'A' + r + ' ' + r + ' 0 0 1 ' + x + ' ' + (y + height - r) + 'V' + (y + r) + 'A' + r + ' ' + r + ' 0 0 1 ' + (x + r) + ' ' + y + 'Z';
  }
  function updateRoomNotch() {
    if (details.classList.contains('is-switching')) return;
    const capStyle = getComputedStyle(details, '::before');
    const capWidth = parseFloat(capStyle.width);
    const capRadius = Math.min(parseFloat(capStyle.borderTopLeftRadius) || 0, capWidth / 2);
    const detailsRect = details.getBoundingClientRect();
    const capHeight = detailsRect.height;
    const label = centerRoomLabel.getBoundingClientRect();
    const wheelRect = labelShell.getBoundingClientRect();
    if (!capWidth || !capHeight || !wheelRect.width) return;
    const hasLabel = label.width > 0 && label.height > 0;
    const size = [Math.round(capWidth), Math.round(capHeight), hasLabel ? Math.round(label.width) : 0, hasLabel ? Math.round(label.height) : 0, Math.round(wheelRect.width), Math.round(wheelRect.top - detailsRect.top)].join(',');
    if (size === roomNotchSize) return;
    roomNotchSize = size;

    // Draw exact 1px skin-colored border along arch (+ center notch if label visible), clipped strictly to circular wheel
    let svg = details.querySelector('.arch-border-svg');
    if (!svg) {
      svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      svg.setAttribute('class', 'arch-border-svg');
      svg.setAttribute('aria-hidden', 'true');
      details.prepend(svg);
    }
    const svgH = Math.max(180, Math.ceil(capRadius + 24));
    let d;
    if (hasLabel) {
      const width = label.width + 20, height = label.height + 20;
      const outline = 'M0 0H' + capWidth + 'V' + capHeight + 'H0Z';
      const notch = capsulePath((capWidth - width) / 2, -height / 2, width, height);
      details.style.setProperty('--room-label-notch', 'path(evenodd,"' + outline + notch + '")');
      const nx1 = (capWidth - width) / 2;
      const nx2 = (capWidth + width) / 2;
      const nr = height / 2;
      const R = Math.min(capRadius, Math.max(0, nx1 - 1));
      d =
        'M0.5 ' + R +
        ' A ' + R + ' ' + R + ' 0 0 1 ' + R + ' 0.5' +
        ' H ' + nx1 +
        ' A ' + nr + ' ' + nr + ' 0 0 0 ' + (nx1 + nr) + ' ' + (nr + 0.5) +
        ' H ' + (nx2 - nr) +
        ' A ' + nr + ' ' + nr + ' 0 0 0 ' + nx2 + ' 0.5' +
        ' H ' + (capWidth - R) +
        ' A ' + R + ' ' + R + ' 0 0 1 ' + (capWidth - 0.5) + ' ' + R;
    } else {
      details.style.removeProperty('--room-label-notch');
      const R = Math.min(capRadius, capWidth / 2);
      d =
        'M0.5 ' + R +
        ' A ' + R + ' ' + R + ' 0 0 1 ' + R + ' 0.5' +
        ' H ' + (capWidth - R) +
        ' A ' + R + ' ' + R + ' 0 0 1 ' + (capWidth - 0.5) + ' ' + R;
    }
    const cx = capWidth / 2;
    const cy = (wheelRect.top + wheelRect.height / 2) - detailsRect.top;
    const cr = (wheelRect.width / 2) + 0.5;
    svg.setAttribute('width', String(capWidth));
    svg.setAttribute('height', String(svgH));
    svg.setAttribute('viewBox', '0 0 ' + capWidth + ' ' + svgH);
    svg.innerHTML =
      '<defs><clipPath id="tad-wheel-arch-clip"><circle cx="' + cx + '" cy="' + cy + '" r="' + cr + '"/></clipPath></defs>' +
      '<path d="' + d + '" fill="none" stroke="var(--primary)" stroke-width="1" clip-path="url(#tad-wheel-arch-clip)"/>';
  }
  const roomNotchObserver = new ResizeObserver(updateRoomNotch);
  roomNotchObserver.observe(details);
  roomNotchObserver.observe(centerRoomLabel);
  roomNotchObserver.observe(labelShell);
  details.addEventListener('transitionend', () => updateRoomNotch());

  /* Curved labels around circular wheel rim */
  function roomBandPath(size, angle, halfSpan, halfWidth) {
    const center = size / 2, radius = size / 2;
    const point = (r, a) => { const rad = a * Math.PI / 180; return (center + r * Math.cos(rad)) + ' ' + (center + r * Math.sin(rad)); };
    const start = angle + halfSpan, end = angle - halfSpan, outer = radius + halfWidth, inner = radius - halfWidth;
    return 'M' + point(outer, start) + 'A' + outer + ' ' + outer + ' 0 0 0 ' + point(outer, end) + 'A' + halfWidth + ' ' + halfWidth + ' 0 0 0 ' + point(inner, end) + 'A' + inner + ' ' + inner + ' 0 0 1 ' + point(inner, start) + 'A' + halfWidth + ' ' + halfWidth + ' 0 0 0 ' + point(outer, start) + 'Z';
  }
  function sizeRoomLabels() {
    const diameter = labelShell.getBoundingClientRect().width;
    if (!diameter) return;
    const radius = diameter / 2, mobile = matchMedia('(max-width:650px)').matches;
    const bandWidth = mobile ? 23 : Math.max(28, Math.min(32, diameter * 0.025));
    const bands = [];
    wheelLabels.querySelectorAll('.curved-room-label').forEach(button => {
      const isLeft = button.dataset.rimRoom === '2';
      const angle = isLeft ? 142 : 38;
      const textEl = button.querySelector('[data-room-label]');
      const value = isLeft ? 'TÂN ÁNH DƯƠNG' : 'CHÍNH HÃNG';
      button.setAttribute('aria-label', 'Mở ảnh sản phẩm — ' + value.toLocaleLowerCase('vi-VN'));
      const textStyle = getComputedStyle(textEl);
      labelMeasure.font = textStyle.fontWeight + ' ' + textStyle.fontSize + ' ' + textStyle.fontFamily;
      const letters = Array.from(value), widths = letters.map(l => labelMeasure.measureText(l).width);
      const textWidth = widths.reduce((sum, w) => sum + w, 0);
      const halfSpan = mobile
        ? Math.max(6, (textWidth + 18 - bandWidth) / 2 / radius * 180 / Math.PI)
        : Math.min(18, Math.max(54, textWidth / 2 + 18) / radius * 180 / Math.PI);
      bands.push({ angle, halfSpan });
      button.style.clipPath = 'path("' + roomBandPath(diameter, angle, halfSpan, bandWidth / 2) + '")';
      let offset = -textWidth / 2;
      textEl.replaceChildren(...letters.map((letter, idx) => {
        const span = document.createElement('span');
        span.textContent = letter;
        const theta = angle - (offset + widths[idx] / 2) / radius * 180 / Math.PI;
        const rad = theta * Math.PI / 180;
        span.style.left = (radius + radius * Math.cos(rad)) + 'px';
        span.style.top = (radius + radius * Math.sin(rad)) + 'px';
        span.style.transform = 'translate(-50%,-50%) rotate(' + (theta - 90) + 'deg)';
        offset += widths[idx];
        return span;
      }));
    });
    const cutouts = bands.map(({ angle, halfSpan }) => roomBandPath(diameter, angle, halfSpan, (bandWidth + 20) / 2)).join('');
    labelShell.style.setProperty('--rim-label-notch', 'path(evenodd,"M0 0H' + diameter + 'V' + diameter + 'H0Z' + cutouts + '")');
    const outline = bands.map(({ angle, halfSpan }) => roomBandPath(diameter + 2, angle, halfSpan, (bandWidth + 20) / 2)).join('');
    labelShell.style.setProperty('--rim-outline-notch', 'path(evenodd,"M0 0H' + (diameter + 2) + 'V' + (diameter + 2) + 'H0Z' + outline + '")');

    // Draw exact 1px skin-colored border along the inner edge of both curved rim cutouts
    let rimSvg = labelShell.querySelector('.rim-notch-border-svg');
    if (!rimSvg) {
      rimSvg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      rimSvg.setAttribute('class', 'rim-notch-border-svg');
      rimSvg.setAttribute('aria-hidden', 'true');
      labelShell.append(rimSvg);
    }
    rimSvg.setAttribute('viewBox', '0 0 ' + diameter + ' ' + diameter);
    rimSvg.innerHTML =
      '<defs><clipPath id="tad-rim-notch-clip"><circle cx="' + radius + '" cy="' + radius + '" r="' + (radius + 0.5) + '"/></clipPath></defs>' +
      '<path d="' + cutouts + '" fill="none" stroke="var(--primary)" stroke-width="1" clip-path="url(#tad-rim-notch-clip)"/>';
  }
  new ResizeObserver(() => { sizeRoomLabels(); updateWheelGeometry(); }).observe(labelShell);
  document.fonts.ready.then(sizeRoomLabels);
  sizeRoomLabels();

  const mobileCards = matchMedia('(max-width: 650px)');
  const cardBreakpoints = [1440, 1152, 880].map(w => matchMedia('(min-width: ' + w + 'px)'));
  const cardColumns = () => cardBreakpoints[0].matches ? 5 : cardBreakpoints[1].matches ? 4 : cardBreakpoints[2].matches ? 3 : 2;
  const cardPageSize = () => cardColumns() * 2;
  let pageSize = cardPageSize();
  let pageCount = Math.max(1, Math.ceil(filteredProducts.length / pageSize));

  const SAVED_KEY = 'tad_saved_products';
  const validIds = new Set(allProducts.map(p => p.id));
  const saved = new Set();
  try {
    const rawSaved = JSON.parse(localStorage.getItem(SAVED_KEY) || '[]');
    if (Array.isArray(rawSaved)) rawSaved.forEach(id => { if (validIds.has(id)) saved.add(id); });
  } catch (e) {}
  function persistSaved() {
    try { localStorage.setItem(SAVED_KEY, JSON.stringify([...saved])); } catch (e) {}
  }
  function syncSavedUi() {
    const cnt = document.getElementById('saved-count');
    const btn = document.getElementById('open-saved-btn');
    if (cnt) cnt.textContent = String(saved.size);
    if (btn) btn.classList.toggle('has-saved', saved.size > 0);
  }
  syncSavedUi();
  let page = 0, photo = 0, sequence = 0, lastFocus = null, toastTimer;
  let wheelAnimations = [], pagingAnimations = [];
  let pagingBusy = false, pagingRun = 0;
  let dialogAnimations = [], dialogRun = 0, dialogClosing = false;

  const preloadImages = files => Promise.all([...new Set(files)].map(file => {
    const img = new Image();
    img.src = file;
    return img.decode().catch(() => {});
  }));

  function updateRoomLabels(product) {
    const centerSpan = centerRoomLabel.querySelector('[data-room-label]');
    if (centerSpan) {
      centerSpan.textContent = (product.name || 'Tân Ánh Dương').toLocaleUpperCase('vi-VN');
    }
    centerRoomLabel.setAttribute('aria-label', 'Mở ảnh ' + (product.name || 'sản phẩm'));
    sizeRoomLabels();
    updateRoomNotch();
  }

  function getWedges() {
    const diameter = labelShell.getBoundingClientRect().width, center = diameter / 2;
    const polar = angle => ({ x: center + center * Math.cos(angle * Math.PI / 180), y: center + center * Math.sin(angle * Math.PI / 180) });
    const hub = priceHub.getBoundingClientRect();
    const angle = diameter >= 800 ? Math.atan2(diameter * 0.15, Math.max(1, hub.width / 2)) * 180 / Math.PI : 60;
    const edges = [0, angle, 180 - angle, 180, 180 + angle, 360 - angle, 360];
    return edges.slice(0, -1).map((start, i) => {
      const end = edges[i + 1], a = polar(start), b = polar(end), pts = [{ x: center, y: center }, a, b];
      [0, 90, 180, 270, 360].filter(t => t > start && t < end).forEach(t => pts.push(polar(t)));
      const xs = pts.map(p => p.x), ys = pts.map(p => p.y);
      return { start, path: 'M' + center + ' ' + center + ' L' + a.x + ' ' + a.y + ' A' + center + ' ' + center + ' 0 0 1 ' + b.x + ' ' + b.y + ' Z', x: Math.min(...xs), y: Math.min(...ys), w: Math.max(...xs) - Math.min(...xs), h: Math.max(...ys) - Math.min(...ys) };
    });
  }

  function layoutWheelLayer(layer, wedges) {
    const diameter = labelShell.getBoundingClientRect().width;
    const panels = layer.querySelectorAll('.room-panel'), dividers = layer.querySelectorAll('.panel-divider');
    wedges.forEach((w, i) => {
      panels[i].style.clipPath = 'path("' + w.path + '")';
      const img = panels[i].querySelector('img');
      Object.assign(img.style, { left: w.x + 'px', top: w.y + 'px', width: w.w + 'px', height: w.h + 'px' });
      Object.assign(dividers[i].style, { width: (diameter / 2) + 'px', height: (6 * diameter / 800) + 'px', transform: 'translateY(-50%) rotate(' + w.start + 'deg)' });
    });
  }

  function updateWheelGeometry() {
    const wedges = getWedges();
    wheel.querySelectorAll('.wheel-layer').forEach(layer => layoutWheelLayer(layer, wedges));
  }

  function makeWheel(product) {
    const layer = document.createElement('div');
    layer.className = 'wheel-layer';
    layer.setAttribute('role', 'group');
    layer.setAttribute('aria-label', 'Ba góc nhìn của ' + product.name);
    const wedges = getWedges();
    const hero = product.heroPhotos || product.photos;
    wedges.forEach((w, i) => {
      const slot = i % 3;
      const photoIdx = Math.min(slot, product.photos.length - 1);
      const panel = document.createElement('div');
      panel.className = 'room-panel';
      panel.dataset.room = String(photoIdx);
      const img = document.createElement('img');
      img.src = hero[slot]?.src || product.photos[0].src;
      img.alt = '';
      img.draggable = false;
      panel.append(img);
      if (i < 3) {
        panel.setAttribute('role', 'button');
        panel.tabIndex = 0;
        panel.setAttribute('aria-label', 'Xem ' + (hero[slot]?.label || 'chi tiết') + ' của ' + product.name);
      } else {
        panel.setAttribute('aria-hidden', 'true');
      }
      layer.append(panel);
    });
    wedges.forEach(() => {
      const divider = document.createElement('span');
      divider.className = 'panel-divider';
      divider.setAttribute('aria-hidden', 'true');
      layer.append(divider);
    });
    layoutWheelLayer(layer, wedges);
    layer.addEventListener('click', e => { const r = e.target.closest('[data-room]'); if (r) openDetails(Number(r.dataset.room)); });
    layer.addEventListener('keydown', e => { const r = e.target.closest('[data-room]'); if (r && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); openDetails(Number(r.dataset.room)); } });
    return layer;
  }

  /* Category Filter Pills */
  const filterWrap = document.getElementById('category-filters');
  function applyCategoryFilter(slug, scrollToList = false) {
    activeCategory = slug;
    if (slug === 'all') {
      filteredProducts = allProducts.slice();
    } else if (slug === 'saved') {
      filteredProducts = allProducts.filter(p => saved.has(p.id));
      if (!filteredProducts.length) {
        activeCategory = 'all';
        filteredProducts = allProducts.slice();
      }
    } else {
      filteredProducts = allProducts.filter(p => Array.isArray(p.categorySlugs) ? p.categorySlugs.includes(slug) : p.categorySlug === slug);
    }
    if (!filteredProducts.length) filteredProducts = allProducts.slice();
    resetPaging();
    page = 0;
    pageCount = Math.max(1, Math.ceil(filteredProducts.length / pageSize));
    renderCategoryFilters();
    renderPager();
    renderCards();
    if (!filteredProducts.some(p => p.id === selectedProduct.id)) {
      selectProduct(filteredProducts[0], false, false);
    }
    if (scrollToList) {
      document.getElementById('san-pham')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }
  function renderCategoryFilters() {
    if (!filterWrap) return;
    const cats = [{ slug: 'all', name: 'Tất cả sản phẩm', count: allProducts.length }];
    if (saved.size > 0) {
      cats.push({ slug: 'saved', name: '♥ Đã lưu', count: saved.size });
    }
    cats.push(...(site.categories || []));
    filterWrap.replaceChildren(...cats.map(cat => {
      if (cat.slug !== 'all' && cat.slug !== 'saved' && cat.url) {
        const link = document.createElement('a');
        link.className = 'cat-pill';
        link.href = cat.url;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.innerHTML = '<span>' + escapeHtml(cat.name) + '</span><span class="cat-count">(' + cat.count + ')</span>';
        return link;
      }
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'cat-pill' + (cat.slug === 'saved' ? ' cat-pill-saved' : '') + (activeCategory === cat.slug ? ' is-active' : '');
      btn.setAttribute('aria-pressed', String(activeCategory === cat.slug));
      btn.innerHTML = '<span>' + escapeHtml(cat.name) + '</span><span class="cat-count">(' + cat.count + ')</span>';
      btn.addEventListener('click', () => {
        if (activeCategory === cat.slug) return;
        applyCategoryFilter(cat.slug, false);
      });
      return btn;
    }));
  }

  function renderCards() {
    track.replaceChildren();
    const start = Math.min(page * pageSize, Math.max(0, filteredProducts.length - pageSize));
    filteredProducts.slice(start, start + pageSize).forEach(product => {
      const card = document.createElement('article');
      card.tabIndex = 0;
      card.className = 'property-card';
      card.dataset.productId = product.id;
      card.setAttribute('aria-pressed', String(product.id === selectedProduct.id));
      const thumbs = product.photos.slice(1, 3).map(p => '<img src="' + escapeHtml(p.src) + '" alt="" title="' + escapeHtml(p.label) + '" width="64" height="46" loading="lazy" decoding="async" draggable="false">').join('');
      const highlights = (product.tags || []).slice(0, 2).map(tag => '<span>' + escapeHtml(tag) + '</span>').join('');
      const facts = (product.specs || []).slice(0, 2).map(sp => '<span title="' + escapeHtml(sp.label) + '">' + icon(sp.icon) + '<span>' + escapeHtml(sp.value) + '</span></span>').join('');
      card.innerHTML =
        '<span class="card-media">' +
          '<img class="card-cover" src="' + escapeHtml(product.photos[0].src) + '" alt="' + escapeHtml(product.name) + '" width="640" height="360" loading="lazy" decoding="async" draggable="false">' +
          '<span class="card-type">' + escapeHtml(product.category) + '</span>' +
          '<span class="card-photo-count">' + product.photos.length + ' ảnh</span>' +
          (thumbs ? '<span class="card-thumbnails" aria-hidden="true">' + thumbs + '</span>' : '') +
        '</span>' +
        '<span class="card-body">' +
          '<strong class="card-name">' + escapeHtml(product.name) + '</strong>' +
          '<span class="card-location">' + icon('pin') + '<span><b>' + escapeHtml(product.location) + '</b></span></span>' +
          (facts ? '<span class="card-facts">' + facts + '</span>' : '') +
          (highlights ? '<span class="card-highlights">' + highlights + '</span>' : '') +
          '<span class="card-price-row"><span><span class="card-price">' + escapeHtml(product.priceValue) + '</span><span class="card-unit-price">' + escapeHtml(product.priceUnit) + '</span></span></span>' +
          '<span class="card-actions">' +
            '<button type="button" class="card-action-btn card-action-overview" data-card-action="overview" aria-label="Xem tổng quan ' + escapeHtml(product.name) + '">Tổng quan</button>' +
            '<a class="card-action-btn card-action-detail" data-card-action="detail" href="' + escapeHtml(product.permalink || '#') + '" aria-label="Xem chi tiết ' + escapeHtml(product.name) + '">Chi tiết <span aria-hidden="true">↗</span></a>' +
          '</span>' +
        '</span>';
      track.append(card);
    });
    document.getElementById('counter').textContent = 'TRANG ' + String(page + 1).padStart(2, '0') + ' / ' + String(pageCount).padStart(2, '0');
    [...pager.children].forEach((button, i) => {
      button.classList.toggle('active', i === page);
      if (i === page) button.setAttribute('aria-current', 'page');
      else button.removeAttribute('aria-current');
    });
    const prevBtn = document.getElementById('previous');
    const nextBtn = document.getElementById('next');
    if (prevBtn) prevBtn.style.visibility = pageCount > 1 ? 'visible' : 'hidden';
    if (nextBtn) nextBtn.style.visibility = pageCount > 1 ? 'visible' : 'hidden';
  }

  let wheelScroll = null;
  function revealWheel() {
    if (wheelScroll) return wheelScroll.ready;
    const frame = stage.getBoundingClientRect(), headerEdge = header.getBoundingClientRect().bottom;
    const available = window.innerHeight - headerEdge;
    const visible = Math.max(0, Math.min(frame.bottom, window.innerHeight) - Math.max(frame.top, headerEdge));
    if (frame.top >= headerEdge - 12 && visible >= Math.min(frame.height, available) * 0.9) return Promise.resolve();
    const origin = window.scrollY, left = window.scrollX;
    const target = Math.max(0, Math.round(origin + frame.top - headerEdge)), distance = target - origin;
    if (Math.abs(distance) < 2) return Promise.resolve();
    if (reducedMotion.matches) { window.scrollTo({ top: target, left, behavior: 'instant' }); return Promise.resolve(); }
    const duration = Math.min(820, Math.max(340, 280 + Math.abs(distance) * 0.22));
    let animation, started, resolveReady;
    const ready = new Promise(resolve => { resolveReady = resolve; });
    const finish = () => {
      cancelAnimationFrame(animation);
      for (const ev of ['wheel', 'touchstart', 'pointerdown', 'resize', 'blur']) window.removeEventListener(ev, finish);
      wheelScroll = null; resolveReady();
    };
    wheelScroll = { ready };
    for (const ev of ['wheel', 'touchstart', 'pointerdown', 'resize', 'blur']) window.addEventListener(ev, finish, { passive: true });
    const tick = time => {
      started ??= time;
      const progress = Math.min(1, (time - started) / duration);
      const eased = progress < 0.5 ? 4 * progress ** 3 : 1 - (-2 * progress + 2) ** 3 / 2;
      window.scrollTo({ top: origin + distance * eased, left, behavior: 'instant' });
      if (Math.abs(window.scrollY - target) <= 18) resolveReady();
      if (progress < 1) animation = requestAnimationFrame(tick);
      else finish();
    };
    animation = requestAnimationFrame(tick);
    return ready;
  }

  async function selectProduct(product, initial = false, shouldScroll = true, turnOverride = null) {
    if (!product) return;
    if (product.id === selectedProduct.id && !initial) { if (shouldScroll) await revealWheel(); return; }
    const oldIndex = allProducts.findIndex(p => p.id === selectedProduct.id);
    const newIndex = allProducts.findIndex(p => p.id === product.id);
    const run = ++sequence;
    const arrival = (initial || !shouldScroll) ? Promise.resolve() : revealWheel();
    const turn = turnOverride !== null ? turnOverride : (newIndex > oldIndex ? -180 : 180);
    selectedProduct = product;

    const updateDetails = () => {
      document.getElementById('property-name').textContent = product.name;
      document.getElementById('category').textContent = product.category.toLocaleUpperCase('vi-VN');
      document.getElementById('description').textContent = product.description;
      document.getElementById('property-meta').innerHTML = (product.specs || []).map(sp => '<span class="spec-chip"><span class="spec-chip-ico">' + icon(sp.icon) + '</span><span class="spec-chip-text"><small>' + escapeHtml(sp.label) + '</small><strong>' + escapeHtml(sp.value) + '</strong></span></span>').join('');
      document.getElementById('tags').replaceChildren(...(product.tags || []).map(tag => { const s = document.createElement('span'); s.textContent = tag; return s; }));
      document.getElementById('open-details').innerHTML = '<span class="detail-link-content">' + escapeHtml(product.buttonText) + ' <span aria-hidden="true">↗</span></span>';
    };
    const updatePrice = () => {
      document.getElementById('hub-value').textContent = product.priceValue;
      document.getElementById('hub-unit').textContent = product.priceUnit;
      priceHub.setAttribute('aria-label', 'Xem chi tiết ' + product.name);
    };

    track.querySelectorAll('.property-card').forEach(c => c.setAttribute('aria-pressed', String(c.dataset.productId === selectedProduct.id)));
    const layer = makeWheel(product);
    if (initial || reducedMotion.matches) {
      wheelLabels.classList.remove('is-switching');
      priceHub.classList.remove('is-switching');
      details.classList.remove('is-switching');
      updatePrice(); updateDetails(); updateRoomLabels(product);
      wheelAnimations.forEach(a => a.cancel()); wheelAnimations = [];
      wheel.replaceChildren(layer);
      return;
    }

    await Promise.all([preloadImages(product.photos.map(p => p.src)), arrival]);
    if (run !== sequence) return;
    details.classList.add('is-switching');
    wheelLabels.classList.add('is-switching');
    priceHub.classList.add('is-switching');
    wheelAnimations.forEach(a => a.cancel()); wheelAnimations = [];
    wheel.querySelectorAll('.is-outgoing').forEach(el => el.remove());
    const old = wheel.firstElementChild;
    if (old) { old.classList.add('is-outgoing'); old.inert = true; old.setAttribute('aria-hidden', 'true'); }
    wheel.append(layer);
    if (old) wheelAnimations.push(old.animate([{ opacity: 1, transform: 'rotate(0deg)' }, { opacity: 0, transform: 'rotate(' + turn + 'deg)' }], { duration: 720, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'forwards' }));
    wheelAnimations.push(layer.animate([{ opacity: 0, transform: 'rotate(' + (-turn) + 'deg)' }, { opacity: 1, transform: 'rotate(0deg)' }], { duration: 720, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'both' }));
    const turnDone = Promise.allSettled(wheelAnimations.map(a => a.finished));
    await new Promise(resolve => setTimeout(resolve, 430));
    if (run !== sequence) return;
    updatePrice(); updateDetails(); updateRoomLabels(product); updateRoomNotch();
    await new Promise(resolve => setTimeout(resolve, 80));
    if (run !== sequence) return;
    priceHub.classList.remove('is-switching');
    wheelLabels.classList.remove('is-switching');
    details.classList.remove('is-switching');
    requestAnimationFrame(() => updateRoomNotch());
    await turnDone;
    if (run !== sequence) return;
    old?.remove(); wheelAnimations.forEach(a => a.cancel()); wheelAnimations = [];
    updateRoomNotch();
  }

  function resetPaging() {
    ++pagingRun;
    pagingAnimations.forEach(a => a.cancel()); pagingAnimations = [];
    track.querySelector('.listing-outgoing')?.remove();
    track.classList.remove('is-paging'); track.style.minHeight = '';
    track.inert = false;
    pagingBusy = false;
  }

  async function changePage(index, direction) {
    if (pagingBusy || dialog.open || pageCount < 2) return;
    const next = (index + pageCount) % pageCount;
    if (next === page) return;
    if (reducedMotion.matches) { page = next; renderCards(); return; }
    const sign = direction ?? (next > page ? 1 : -1), run = ++pagingRun;
    pagingBusy = true; track.inert = true;
    try {
      const start = Math.min(next * pageSize, Math.max(0, filteredProducts.length - pageSize));
      await preloadImages(filteredProducts.slice(start, start + pageSize).map(p => p.photos[0].src));
      if (run !== pagingRun) return;
      const oldCards = [...track.children], layout = getComputedStyle(track), height = track.getBoundingClientRect().height;
      const outgoing = document.createElement('div'); outgoing.className = 'listing-outgoing';
      outgoing.setAttribute('aria-hidden', 'true'); outgoing.inert = true;
      outgoing.style.gridTemplateColumns = layout.gridTemplateColumns;
      outgoing.style.gap = layout.gap; outgoing.style.padding = layout.padding;
      outgoing.style.height = height + 'px';
      track.style.minHeight = height + 'px'; track.classList.add('is-paging');
      page = next; renderCards();
      const newCards = [...track.children];
      outgoing.append(...oldCards); track.append(outgoing);
      const distance = track.getBoundingClientRect().width + 16;
      const stagger = oldCards.length > 5 ? 24 : 48, exitDur = 380, entryDur = 440, entryStart = exitDur + (oldCards.length - 1) * stagger;
      const slide = (cards, entering) => cards.forEach((card, i) => {
        const order = sign > 0 ? i : cards.length - 1 - i;
        pagingAnimations.push(card.animate([
          { transform: 'translateX(' + (entering ? sign * distance : 0) + 'px)' },
          { transform: 'translateX(' + (entering ? 0 : -sign * distance) + 'px)' }
        ], { duration: entering ? entryDur : exitDur, delay: order * stagger + (entering ? entryStart : 0), easing: entering ? 'cubic-bezier(.22,.61,.36,1)' : 'cubic-bezier(.4,0,.6,1)', fill: 'both' }));
      });
      slide(oldCards, false); slide(newCards, true);
      await Promise.allSettled(pagingAnimations.map(a => a.finished));
    } finally {
      if (run === pagingRun) resetPaging();
    }
  }

  track.addEventListener('click', e => {
    const card = e.target.closest('.property-card');
    if (!card) return;
    const found = filteredProducts.find(p => p.id === card.dataset.productId);
    if (!found) return;
    const actionEl = e.target.closest('[data-card-action]');
    if (actionEl) {
      if (actionEl.dataset.cardAction === 'overview') {
        e.preventDefault();
        e.stopPropagation();
        selectProduct(found, false, false);
        openDetails(0);
      }
      return;
    }
    selectProduct(found, false, true);
  });
  track.addEventListener('keydown', e => {
    if (e.target.classList.contains('property-card') && (e.key === 'Enter' || e.key === ' ')) {
      e.preventDefault();
      const found = filteredProducts.find(p => p.id === e.target.dataset.productId);
      if (found) selectProduct(found, false, true);
    }
  });

  function renderPager() {
    pager.replaceChildren();
    if (pageCount < 2) return;
    for (let i = 0; i < pageCount; i++) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.setAttribute('aria-label', 'Trang sản phẩm ' + (i + 1));
      btn.addEventListener('click', () => changePage(i));
      pager.append(btn);
    }
  }

  function updateCardLayout() {
    const nextSize = cardPageSize();
    if (nextSize === pageSize) return;
    resetPaging();
    pageSize = nextSize;
    pageCount = Math.max(1, Math.ceil(filteredProducts.length / pageSize));
    page = Math.min(page, pageCount - 1);
    renderPager(); renderCards();
  }
  cardBreakpoints.forEach(q => q.addEventListener('change', updateCardLayout));
  mobileCards.addEventListener('change', updateCardLayout);
  document.getElementById('previous').addEventListener('click', () => changePage(page - 1, -1));
  document.getElementById('next').addEventListener('click', () => changePage(page + 1, 1));

  /* Product Detail Modal (<dialog>) */
  function updatePhoto(index) {
    const photos = selectedProduct.photos;
    const count = photos.length;
    photo = ((index % count) + count) % count;
    const img = document.getElementById('modal-image');
    img.src = photos[photo].src;
    img.alt = photos[photo].label + ' — ' + selectedProduct.name;
    document.getElementById('modal-room').textContent = String(photo + 1).padStart(2, '0') + ' / ' + String(count).padStart(2, '0');
    document.querySelectorAll('[data-thumbnail]').forEach(b => b.setAttribute('aria-pressed', String(Number(b.dataset.thumbnail) === photo)));
  }

  function updateSaved() {
    const isSaved = saved.has(selectedProduct.id);
    const btn = document.getElementById('save-property');
    btn.setAttribute('aria-pressed', String(isSaved));
    btn.innerHTML = '<span aria-hidden="true">' + (isSaved ? '♥' : '♡') + '</span> ' + (isSaved ? 'Đã lưu quan tâm' : 'Lưu quan tâm');
  }

  const detailTabs = [...dialog.querySelectorAll('[data-detail-tab]')];
  function setDetailTab(name) {
    detailTabs.forEach(tab => {
      const active = tab.dataset.detailTab === name;
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
      document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
    });
    if (name === 'map') {
      const frame = document.getElementById('modal-map');
      if (!frame.hasAttribute('src')) {
        frame.src = 'https://maps.google.com/maps?q=' + encodeURIComponent(selectedProduct.mapQuery || 'Hà Nội, Việt Nam') + '&z=12&hl=vi&output=embed';
      }
    }
  }
  detailTabs.forEach(tab => tab.addEventListener('click', () => setDetailTab(tab.dataset.detailTab)));

  function openDetails(room = 0) {
    if (dialog.open) return;
    lastFocus = document.activeElement;
    const p = selectedProduct;
    setDetailTab('information');
    const mapFrame = document.getElementById('modal-map');
    mapFrame.removeAttribute('src');
    document.getElementById('modal-map-location').textContent = p.location;
    document.getElementById('modal-map-link').href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(p.mapQuery || 'Hà Nội, Việt Nam');
    const inquiry = document.getElementById('modal-contact-form');
    inquiry.reset();
    inquiry.elements.namedItem('property').value = p.name;
    const st = inquiry.querySelector('[data-contact-status]');
    if (st) { st.hidden = true; st.textContent = ''; st.className = 'contact-status'; }

    document.getElementById('modal-name').textContent = p.name;
    document.getElementById('modal-category').textContent = p.category.toLocaleUpperCase('vi-VN');
    document.getElementById('modal-description').textContent = p.description;
    document.getElementById('modal-price').innerHTML = escapeHtml(p.priceValue) + ' <small>' + escapeHtml(p.priceUnit) + '</small>';
    document.getElementById('modal-facts').innerHTML =
      (p.specs || []).map(sp => '<div><small>' + escapeHtml(sp.label) + '</small><strong>' + escapeHtml(sp.value) + '</strong></div>').join('') +
      '<div class="detail-location">' + escapeHtml(p.location) + '</div>';
    document.getElementById('modal-features').replaceChildren(...(p.features || []).map(f => { const li = document.createElement('li'); li.textContent = f; return li; }));
    const permalinkEl = document.getElementById('modal-permalink');
    if (permalinkEl) permalinkEl.href = p.permalink || '#';

    const thumbsWrap = document.getElementById('room-thumbnails');
    thumbsWrap.style.setProperty('--gallery-count', p.photos.length);
    thumbsWrap.replaceChildren(...p.photos.map((ph, i) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.dataset.thumbnail = String(i);
      btn.setAttribute('aria-label', 'Ảnh ' + (i + 1));
      btn.innerHTML = '<img src="' + escapeHtml(ph.src) + '" alt="" width="160" height="90">';
      btn.addEventListener('click', () => updatePhoto(i));
      return btn;
    }));

    updateSaved();
    updatePhoto(room);
    document.getElementById('morph-price').textContent = p.priceValue;
    document.getElementById('morph-unit').textContent = p.priceUnit;
    dialog.showModal();
    dialogSurface.scrollTop = 0;
    document.getElementById('close-dialog').focus({ preventScroll: true });
  }

  function closeDetails() {
    if (!dialog.open || dialogClosing) return;
    dialog.close();
    priceHub.classList.remove('is-morph-source');
    lastFocus?.focus({ preventScroll: true });
  }

  wheelLabels.addEventListener('click', e => { const l = e.target.closest('[data-rim-room]'); if (l) openDetails(Number(l.dataset.rimRoom)); });
  centerRoomLabel.addEventListener('click', () => openDetails(1));
  priceHub.addEventListener('click', () => openDetails(0));
  document.getElementById('open-details').addEventListener('click', () => openDetails(0));
  document.getElementById('close-dialog').addEventListener('click', closeDetails);
  dialog.addEventListener('click', e => {
    if (e.target === dialog) {
      const r = dialogSurface.getBoundingClientRect();
      if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) closeDetails();
    }
  });
  dialog.addEventListener('keydown', e => {
    if (e.target.closest('[role="tablist"],input,textarea,select,iframe')) return;
    if (e.key === 'ArrowRight') { e.preventDefault(); updatePhoto(photo + 1); }
    if (e.key === 'ArrowLeft') { e.preventDefault(); updatePhoto(photo - 1); }
  });
  document.getElementById('photo-prev').addEventListener('click', () => updatePhoto(photo - 1));
  document.getElementById('photo-next').addEventListener('click', () => updatePhoto(photo + 1));

  function stepHeroProduct(delta) {
    const list = filteredProducts.length ? filteredProducts : allProducts;
    if (list.length < 2) return;
    const cur = list.findIndex(p => p.id === selectedProduct.id);
    const nextIdx = ((cur < 0 ? 0 : cur) + delta + list.length) % list.length;
    const targetPage = Math.floor(nextIdx / pageSize);
    if (targetPage !== page && pageCount > 1) {
      page = targetPage;
      renderCards();
      renderPager();
    }
    selectProduct(list[nextIdx], false, false, delta > 0 ? -180 : 180);
  }
  const stagePrevBtn = document.getElementById('stage-prev');
  const stageNextBtn = document.getElementById('stage-next');
  if (stagePrevBtn) stagePrevBtn.addEventListener('click', () => stepHeroProduct(-1));
  if (stageNextBtn) stageNextBtn.addEventListener('click', () => stepHeroProduct(1));
  function showToast(msg) {
    const toast = document.getElementById('toast');
    if (!toast) return;
    toast.textContent = msg;
    toast.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { toast.hidden = true; }, 2800);
  }
  document.getElementById('save-property').addEventListener('click', () => {
    const id = selectedProduct.id;
    if (saved.has(id)) saved.delete(id);
    else saved.add(id);
    persistSaved();
    syncSavedUi();
    updateSaved();
    if (activeCategory === 'saved') {
      applyCategoryFilter(saved.size > 0 ? 'saved' : 'all', false);
    } else {
      renderCategoryFilters();
    }
    showToast(saved.has(id) ? 'Đã lưu vào danh sách ưa thích (' + saved.size + ').' : 'Đã bỏ lưu sản phẩm.');
  });
  const openSavedBtn = document.getElementById('open-saved-btn');
  if (openSavedBtn) {
    openSavedBtn.addEventListener('click', () => {
      if (saved.size === 0) {
        showToast('Chưa có sản phẩm đã lưu — mở chi tiết sản phẩm và bấm nút ♥ để lưu nhé!');
        return;
      }
      applyCategoryFilter('saved', true);
    });
  }

  /* -----------------------------------------------------------------------
   * 3. Native WordPress AJAX Inquiry Submission
   * ----------------------------------------------------------------------- */
  document.querySelectorAll('.contact-form').forEach(form => {
    form.addEventListener('submit', async event => {
      event.preventDefault();
      const submitBtn = form.querySelector('.contact-submit');
      const statusEl = form.querySelector('[data-contact-status]');
      const fd = new FormData(form);
      fd.append('action', 'tad_submit_inquiry');
      fd.append('nonce', site.nonce || '');

      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Đang gửi yêu cầu...';
      statusEl.hidden = true;
      statusEl.className = 'contact-status';

      try {
        const res = await fetch(site.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' });
        const json = await res.json();
        if (res.ok && json.success) {
          statusEl.textContent = json.data?.message || 'Đã gửi yêu cầu thành công! Chúng tôi sẽ liên hệ lại sớm.';
          statusEl.classList.add('is-success');
          statusEl.hidden = false;
          form.reset();
        } else {
          throw new Error(json.data?.message || 'Không thể gửi yêu cầu lúc này. Vui lòng gọi trực tiếp hotline.');
        }
      } catch (err) {
        statusEl.textContent = err.message || 'Kết nối chưa ổn định. Vui lòng gọi trực tiếp ' + (site.phoneDisplay || '');
        statusEl.classList.add('is-error');
        statusEl.hidden = false;
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    });
  });

  /* Initial render */
  renderCategoryFilters();
  renderPager();
  renderCards();
  selectProduct(allProducts[0], true, false);
})();
