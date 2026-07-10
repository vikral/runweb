/* ==============================================================
   RunWeb landing — scroll engine
============================================================== */
(() => {
  const T = window.RW_TOKENS || {};
  const root = document.documentElement;

  function applyTokens() {
    if (T.primary)     root.style.setProperty('--primary', T.primary);
    if (T.primaryDeep) root.style.setProperty('--primary-deep', T.primaryDeep);
    if (T.ink)         root.style.setProperty('--ink', T.ink);
    if (T.paper)       root.style.setProperty('--paper', T.paper);
    if (T.paperWarm)   root.style.setProperty('--paper-warm', T.paperWarm);
    const sb = document.getElementById('speedBg');
    if (sb) sb.style.display = T.speedLines ? '' : 'none';
  }
  applyTokens();

  // ---------- Speed-line backdrop ----------
  (function buildStreaks() {
    const g = document.getElementById('streaks');
    if (!g) return;
    g.innerHTML = '';
    const N = 22;
    for (let i = 0; i < N; i++) {
      const y = Math.round((i / N) * 900 + (Math.random() * 30 - 15));
      const w = 80 + Math.random() * 600;
      const x = Math.random() * (1440 - w);
      const h = 1 + Math.round(Math.random() * 3);
      const r = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
      r.setAttribute('x', x); r.setAttribute('y', y);
      r.setAttribute('width', w); r.setAttribute('height', h);
      r.setAttribute('rx', h / 2);
      r.setAttribute('fill', 'url(#streak)');
      g.appendChild(r);
    }
  })();

  // ---------- Sticky nav state ----------
  const nav = document.getElementById('nav');
  const onNavScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 12);
  window.addEventListener('scroll', onNavScroll, { passive: true });
  onNavScroll();

  // ---------- Nav active section + sliding pill ----------
  const navLinks = document.getElementById('navLinks');
  const navPill  = document.getElementById('navPill');
  const navAnchors = Array.from(document.querySelectorAll('.nav__links a[data-nav]'));
  const sectionMap = navAnchors.map(a => ({ a, sec: document.getElementById(a.dataset.nav) })).filter(o => o.sec);

  function movePill(target, isActiveTarget) {
    navAnchors.forEach(a => a.classList.remove('is-pill-target'));
    if (!target) { navLinks.classList.remove('has-active'); navLinks.classList.remove('pill-on-active'); return; }
    const r1 = navLinks.getBoundingClientRect();
    const r2 = target.getBoundingClientRect();
    navPill.style.transform = `translateX(${r2.left - r1.left}px)`;
    navPill.style.width = `${r2.width}px`;
    navLinks.classList.add('has-active');
    navLinks.classList.toggle('pill-on-active', !!isActiveTarget);
    target.classList.add('is-pill-target');
  }
  function updateActiveSection() {
    const y = window.scrollY + window.innerHeight * 0.35;
    // Pass 1: scroll line is inside a nav-anchored section
    let current = null;
    for (const {a, sec} of sectionMap) {
      const top = sec.offsetTop;
      const bot = top + sec.offsetHeight;
      if (y >= top && y < bot) { current = a; break; }
    }
    // Pass 2: scroll line is in a gap (e.g. "Every plan includes") —
    // hold the most-recent nav-anchored section whose top has passed.
    if (!current) {
      let best = null, bestTop = -Infinity;
      for (const {a, sec} of sectionMap) {
        const top = sec.offsetTop;
        if (top <= y && top > bestTop) { bestTop = top; best = a; }
      }
      current = best;
    }
    navAnchors.forEach(a => a.classList.toggle('is-active', a === current));
    movePill(current, true);
  }
  window.addEventListener('scroll', updateActiveSection, { passive: true });
  window.addEventListener('resize', updateActiveSection);
  navAnchors.forEach(a => {
    a.addEventListener('mouseenter', () => { if (!a.classList.contains('is-active')) movePill(a, false); });
    a.addEventListener('mouseleave', () => {
      const active = navAnchors.find(x => x.classList.contains('is-active'));
      movePill(active || null, !!active);
    });
  });
  setTimeout(updateActiveSection, 60);

  // ---------- Testimonial slider ----------
  document.querySelectorAll('.quotes__slider').forEach(slider => {
    const track  = slider.querySelector('.quotes__track');
    const slides = track ? Array.from(track.querySelectorAll('.quote')) : [];
    if (slides.length < 2) return;

    const dotsWrap = slider.querySelector('.quotes__dots');
    const prevBtn  = slider.querySelector('.quotes__prev');
    const nextBtn  = slider.querySelector('.quotes__next');
    let current = 0, autoTimer;

    const dots = slides.map((_, i) => {
      const btn = document.createElement('button');
      btn.className = 'quotes__dot';
      btn.setAttribute('aria-label', 'Slide ' + (i + 1));
      btn.addEventListener('click', () => go(i));
      if (dotsWrap) dotsWrap.appendChild(btn);
      return btn;
    });

    function go(idx) {
      current = (idx + slides.length) % slides.length;
      if (track) track.style.transform = 'translateX(-' + (current * 100) + '%)';
      dots.forEach((d, i) => d.classList.toggle('is-active', i === current));
      clearTimeout(autoTimer);
      autoTimer = setTimeout(() => go(current + 1), 5000);
    }

    if (prevBtn) prevBtn.addEventListener('click', () => go(current - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => go(current + 1));

    slider.addEventListener('mouseenter', () => clearTimeout(autoTimer));
    slider.addEventListener('mouseleave', () => { autoTimer = setTimeout(() => go(current + 1), 5000); });

    let touchStartX = 0;
    slider.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', e => {
      const dx = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(dx) > 40) go(current + (dx > 0 ? 1 : -1));
    });

    go(0);
  });

  // ---------- Scroll velocity ----------
  let lastY = window.scrollY, lastT = performance.now(), velocity = 0;
  window.addEventListener('scroll', () => {
    const now = performance.now();
    const dy = window.scrollY - lastY;
    const dt = Math.max(now - lastT, 1);
    velocity = velocity * 0.85 + (dy / dt) * 0.15;
    lastY = window.scrollY; lastT = now;
  }, { passive: true });

  // ---------- Hero pin / morph ----------
  const hero = document.getElementById('hero');
  const driftRows = document.querySelectorAll('.drift__row');
  const heroHead = document.getElementById('heroHead');
  const heroCenter = document.getElementById('heroCenter');
  const heroScroll = document.getElementById('heroScroll');
  const heroMock = document.getElementById('heroMock');
  const heroDrift = document.querySelector('.hero__drift');
  const heroH1 = document.querySelector('.hero__h1');
  const mockA = document.querySelector('.mock--a');
  const mockB = document.querySelector('.mock--b');
  const speedBg = document.getElementById('speedBg');
  const trustTrack = document.getElementById('trustTrack');
  const rowOffsets = Array.from(driftRows).map(() => 0);
  let trustBoost = 0;

  function heroProgress() {
    if (!hero) return 0;
    const r = hero.getBoundingClientRect();
    const total = hero.offsetHeight - window.innerHeight;
    const p = Math.min(Math.max(-r.top / total, 0), 1);
    return p;
  }

  // ---------- How it works ----------
  const howRail = document.querySelector('.how__rail');
  const howPanels = document.querySelectorAll('.how__panel');
  const howBar = document.getElementById('howBar');

  const inds = document.querySelectorAll('.ind[data-parallax]');
  const tilts = document.querySelectorAll('.tilt');

  // Pointer parallax
  let mx = 0, my = 0;
  if (hero) {
    hero.addEventListener('mousemove', (e) => {
      const r = hero.getBoundingClientRect();
      mx = ((e.clientX - r.left) / r.width  - .5) * 2;
      my = ((e.clientY - r.top)  / r.height - .5) * 2;
    });
    hero.addEventListener('mouseleave', () => { mx = 0; my = 0; });
  }

  function loop() {
    const drift = (T.headlineDrift ?? 1) * 0.5;
    const boost = (T.scrollVelocity !== false) ? velocity * 30 : 0;
    driftRows.forEach((row, i) => {
      const dir = parseFloat(row.dataset.vel || '1');
      rowOffsets[i] += dir * drift + dir * boost * 0.06;
      const wrap = 1400;
      if (rowOffsets[i] >  wrap) rowOffsets[i] -= wrap;
      if (rowOffsets[i] < -wrap) rowOffsets[i] += wrap;
      row.style.transform = `translate3d(${rowOffsets[i].toFixed(2)}px, 0, 0)`;
    });

    const hp = heroProgress();

    // Phased choreography across hero scroll (0..1):
    //   A: 0.00 → 0.22   mocks visible centered (and breathing up slightly)
    //   B: 0.22 → 0.45   mocks slide up and fade; solid headline rises in
    //   C: 0.45 → 0.72   headline morphs → outline drift
    //   D: 0.72 → 1.00   outline drift + trust strip translate UP together off-screen
    const easeOut = (x) => 1 - Math.pow(1 - x, 3);
    const clamp01 = (x) => Math.max(0, Math.min(1, x));

    const mockPush    = clamp01((hp - 0.05) / 0.25);     // 0 at start, 1 by 0.30 — pushes mocks up
    const mockFade    = clamp01((hp - 0.22) / 0.18);     // fade out
    const headlineIn  = clamp01((hp - 0.22) / 0.20);     // solid headline rise
    const morph       = clamp01((hp - 0.45) / 0.25);     // solid → outline
    const liftOut     = clamp01((hp - 0.72) / 0.25);     // outline + trust rise out

    // Solid headline: hidden until headlineIn, then visible, then morph kills it
    if (heroH1) {
      const vis = headlineIn * (1 - morph);
      heroH1.style.opacity = vis.toFixed(3);
      const y = (1 - easeOut(headlineIn)) * 80 - liftOut * 160;
      heroH1.style.transform = `translate3d(0, ${y.toFixed(1)}px, 0) scale(${(0.94 + 0.06 * easeOut(headlineIn) - morph * 0.04).toFixed(3)})`;
    }
    if (heroDrift) {
      heroDrift.style.opacity = (morph * (1 - liftOut * 0.2)).toFixed(3);
      heroDrift.style.transform = `translate3d(0, ${(-liftOut * 200).toFixed(1)}px, 0)`;
    }

    // Sub + CTAs: hidden on load (first phase is mocks), rise in with headline, fade HARD once morph starts
    if (heroCenter) {
      const vis = headlineIn * Math.max(0, 1 - morph * 2.2) * (1 - liftOut);
      heroCenter.style.opacity = vis.toFixed(3);
      const y = (1 - easeOut(headlineIn)) * 40 - liftOut * 180;
      heroCenter.style.transform = `translate3d(-50%, ${y.toFixed(1)}px, 0)`;
    }

    // Scroll-down indicator — visible at the very top, fades as user scrolls past phase A
    if (heroScroll) {
      const scrollVis = Math.max(0, 1 - hp * 8);
      heroScroll.style.opacity = scrollVis.toFixed(3);
      heroScroll.style.transform = `translateX(-50%) translateY(${(hp * 40).toFixed(1)}px)`;
    }

    // Mocks: visible from start, drift up + fade as you scroll into phase B
    if (heroMock) heroMock.style.opacity = (1 - mockFade).toFixed(3);
    if (mockA) {
      const tx = mx * 18;
      const ty = -mockPush * 260 + my * -12;
      mockA.style.transform = `translate3d(${tx.toFixed(1)}px, ${ty.toFixed(1)}px, 0) rotateX(${(6 + -my*4).toFixed(2)}deg) rotateY(${(14 + mx*6).toFixed(2)}deg) rotateZ(-3deg)`;
    }
    if (mockB) {
      const tx = -mx * 22;
      const ty = -mockPush * 320 + my * -16;
      mockB.style.transform = `translate3d(${tx.toFixed(1)}px, ${ty.toFixed(1)}px, 0) rotateX(${(7 + -my*3).toFixed(2)}deg) rotateY(${(-15 + mx*5).toFixed(2)}deg) rotateZ(4deg)`;
    }

    // Trust strip lives inside the hero pin and translates UP with outline as we leave
    const trust = document.getElementById('trust');
    if (trust) {
      const enter = clamp01((hp - 0.55) / 0.20);         // fade in after morph is visible
      const y = (1 - easeOut(enter)) * 80 - liftOut * 220;
      trust.style.opacity = enter.toFixed(3);
      trust.style.transform = `translate3d(0, ${y.toFixed(1)}px, 0)`;
    }

    if (speedBg && T.speedLines) {
      speedBg.style.transform = `translate3d(0, ${(window.scrollY * -0.08).toFixed(1)}px, 0)`;
      speedBg.style.opacity = Math.max(0, 0.5 - hp * 0.5).toFixed(2);
    }

    // Trust marquee
    if (trustTrack) {
      trustBoost += -0.6 + velocity * -2.5;
      const w = trustTrack.scrollWidth / 2;
      if (trustBoost < -w) trustBoost += w;
      if (trustBoost > 0)  trustBoost -= w;
      trustTrack.style.transform = `translate3d(${trustBoost.toFixed(1)}px, 0, 0)`;
    }

    // How it works
    if (howRail && howPanels.length) {
      const r     = howRail.getBoundingClientRect();
      const total = howRail.offsetHeight - window.innerHeight;
      const p     = total > 0 ? Math.min(Math.max(-r.top / total, 0), 1) : 0;
      if (howBar) howBar.style.width = (p * 100).toFixed(1) + '%';
      const stepIdx = Math.min(howPanels.length - 1, Math.floor(p * howPanels.length));
      howPanels.forEach((panel, i) => panel.classList.toggle('is-active', i === stepIdx));
    }

    // Industries parallax
    inds.forEach(el => {
      const r = el.getBoundingClientRect();
      const center = (r.top + r.height / 2) - window.innerHeight / 2;
      const k = parseFloat(el.dataset.parallax || '0.2');
      el.style.transform = `translate3d(0, ${(center * -k * 0.12).toFixed(1)}px, 0)`;
    });

    // Service card tilt
    tilts.forEach(el => {
      const r = el.getBoundingClientRect();
      const vh = window.innerHeight;
      const center = (r.top + r.height / 2) - vh / 2;
      const norm = Math.max(-1, Math.min(1, center / vh));
      el.style.transform = `translate3d(0, ${(norm * -8).toFixed(1)}px, 0) rotateX(${(-norm * 5).toFixed(2)}deg) rotateY(${(norm * 4).toFixed(2)}deg)`;
    });

    requestAnimationFrame(loop);
  }
  requestAnimationFrame(loop);

  // ---------- Tweaks ----------
  const tweaks = document.getElementById('tweaks');
  const tw_primary = document.getElementById('tw_primary');
  const tw_hue   = document.getElementById('tw_hue');
  const tw_drift = document.getElementById('tw_drift');
  const tw_speed = document.getElementById('tw_speed');
  const tw_vel   = document.getElementById('tw_vel');
  const tw_close = document.getElementById('tweaksClose');

  tw_primary.value = T.primary || '#8161ff';
  tw_hue.value     = T.accentHue ?? 268;
  tw_drift.value   = T.headlineDrift ?? 1;
  tw_speed.checked = T.speedLines !== false;
  tw_vel.checked   = T.scrollVelocity !== false;

  function persist(edits) {
    Object.assign(T, edits);
    applyTokens();
    if (window.parent !== window) window.parent.postMessage({ type: '__edit_mode_set_keys', edits }, '*');
  }
  function hslToHex(hsl) {
    const tmp = document.createElement('div');
    tmp.style.color = hsl; document.body.appendChild(tmp);
    const rgb = getComputedStyle(tmp).color;
    document.body.removeChild(tmp);
    const m = rgb.match(/\d+/g);
    if (!m) return '#8161ff';
    return '#' + m.slice(0,3).map(n => parseInt(n,10).toString(16).padStart(2,'0')).join('');
  }
  tw_primary.addEventListener('input', () => persist({ primary: tw_primary.value }));
  tw_hue.addEventListener('input', () => {
    const h = parseInt(tw_hue.value, 10);
    const c = `hsl(${h} 85% 65%)`;
    const hex = hslToHex(c);
    persist({ primary: hex, accentHue: h });
    tw_primary.value = hex;
  });
  tw_drift.addEventListener('input', () => persist({ headlineDrift: parseFloat(tw_drift.value) }));
  tw_speed.addEventListener('change', () => persist({ speedLines: tw_speed.checked }));
  tw_vel.addEventListener('change', () => persist({ scrollVelocity: tw_vel.checked }));
  tw_close.addEventListener('click', () => { tweaks.hidden = true; });

  window.addEventListener('message', (e) => {
    if (!e.data || typeof e.data !== 'object') return;
    if (e.data.type === '__activate_edit_mode') tweaks.hidden = false;
    if (e.data.type === '__deactivate_edit_mode') tweaks.hidden = true;
  });
  if (window.parent !== window) window.parent.postMessage({ type: '__edit_mode_available' }, '*');
})();
