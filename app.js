/**
 * L'EXQUISE 1928 — Interactions
 * Intro, hero slider, bubbles canvas, reveals, tabs, nav, lang.
 */
(() => {
  const $ = (s, ctx = document) => ctx.querySelector(s);
  const $$ = (s, ctx = document) => Array.from(ctx.querySelectorAll(s));

  /* ---------- INTRO ---------- */
  const intro = $('#intro');
  const body = document.body;
  function hideIntro() {
    if (!intro) return;
    intro.classList.add('hidden');
    body.classList.remove('intro-lock');
  }
  if (intro) {
    body.classList.add('intro-lock');
    // Let the logo animation play, then reveal the site.
    window.addEventListener('load', () => {
      setTimeout(hideIntro, 2600);
    });
    // Safety fallback
    setTimeout(hideIntro, 4200);
  }

  /* ---------- HEADER ---------- */
  const header = $('#site-header');
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('scrolled', window.scrollY > 40);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- MOBILE NAV ---------- */
  const toggle = $('#navToggle');
  const nav = $('#mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', String(open));
    });
    $$('.nav-link', nav).forEach(a => a.addEventListener('click', () => {
      nav.classList.remove('open');
      toggle.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }));
    document.addEventListener('click', (e) => {
      if (!nav.classList.contains('open')) return;
      if (header && !header.contains(e.target)) {
        nav.classList.remove('open');
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* ---------- HERO SLIDER ---------- */
  const slides = $$('.hero-slide');
  const indicators = $$('.indicator[data-slide]');
  const heroSub = $('#heroSub');
  const heroSubs = [
    "Soda Orange — L'éclat méditerranéen, intense et rafraîchissant.",
    "Soda Citron — Une fraîcheur pétillante, vive et naturelle.",
    "Soda Pomme Verte — Le croquant fruité, léger et désaltérant.",
    "Soda Cassis — L'intensité fruitée, profonde et gourmande.",
    "Soda Pomme Rouge — La douceur fruitée, généreuse et rafraîchissante.",
    "Soda Bitter — Le caractère affirmé, entre amertume et élégance."
  ];
  let currentSlide = 0;
  let sliderTimer = null;

  const flash = document.getElementById('heroFlash');
  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let isTransitioning = false;

  function flavorFlashColor(slide){
    const f = (slide && slide.dataset && slide.dataset.flavor) || '';
    const map = {
      'orange': '#FFB14A',
      'citron': '#F2F06A',
      'pomme-verte': '#9AF06A',
      'cassis': '#D07AE8',
      'pomme-rouge': '#FF6A5A',
      'bitter': '#FF4A4A'
    };
    return map[f] || (slide ? getComputedStyle(slide).getPropertyValue('--glow').trim() : '#FFD36A') || '#FFD36A';
  }

  function goToSlide(index) {
    if (!slides.length) return;
    const next = (index + slides.length) % slides.length;
    if (next === currentSlide) return;
    if (isTransitioning) return;
    const prev = currentSlide;
    currentSlide = next;

    // cinematic flash transition
    if (flash && !reduceMotion) {
      isTransitioning = true;
      flash.style.setProperty('--flash-color', flavorFlashColor(slides[next]));
      flash.classList.remove('play');
      // force reflow
      void flash.offsetWidth;
      flash.classList.add('play');

      // outgoing slide motion
      if (slides[prev]) {
        slides[prev].classList.add('flash-exit');
      }
      // incoming
      slides[next].classList.add('active','flash-enter');

      setTimeout(() => {
        if (slides[prev]) {
          slides[prev].classList.remove('active','flash-exit');
        }
        slides[next].classList.remove('flash-enter');
        isTransitioning = false;
      }, 1600);
    } else {
      slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
    }

    indicators.forEach((b, i) => b.classList.toggle('active', i === currentSlide));
    if (heroSub) {
      heroSub.style.opacity = '0';
      setTimeout(() => {
        const fromSlide = slides[currentSlide] && slides[currentSlide].dataset ? slides[currentSlide].dataset.label : null;
        heroSub.textContent = fromSlide || heroSubs[currentSlide] || heroSubs[0];
        heroSub.style.opacity = '1';
      }, 250);
    }
  }
  function startSlider() {
    stopSlider();
    if (slides.length > 1) sliderTimer = setInterval(() => goToSlide(currentSlide + 1), 5200);
  }
  function stopSlider() { if (sliderTimer) clearInterval(sliderTimer); }

  indicators.forEach(btn => {
    btn.addEventListener('click', () => {
      goToSlide(Number(btn.dataset.slide));
      startSlider();
    });
  });
  if (slides.length) {
    // initial state (no flash)
    slides.forEach((sl,i)=>sl.classList.toggle('active', i===0));
    indicators.forEach((b,i)=>b.classList.toggle('active', i===0));
    if (heroSub) {
      const fromSlide = slides[0] && slides[0].dataset ? slides[0].dataset.label : null;
      heroSub.textContent = fromSlide || heroSubs[0] || '';
    }
    currentSlide = 0;
    startSlider();
  }

  /* ---------- BUBBLES CANVAS (soda fizz / gaz) ---------- */
  const canvas = $('#heroBubbles');
  if (canvas) {
    const ctx = canvas.getContext('2d');
    let w = 0, h = 0, dpr = 1, particles = [], raf = null;

    function resize() {
      const rect = canvas.getBoundingClientRect();
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      w = rect.width;
      h = rect.height;
      canvas.width = Math.floor(w * dpr);
      canvas.height = Math.floor(h * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function makeParticle(randomY = true) {
      // Concentrate bubbles more on the right side (like a glass/fizz) but also some across screen
      const rightBias = Math.random() < 0.55;
      const x = rightBias ? (w * 0.45 + Math.random() * w * 0.6) : (Math.random() * w);
      return {
        x: x,
        y: randomY ? Math.random() * h : h + 20 + Math.random() * 80,
        r: 1.2 + Math.random() * 4.2,
        vy: 0.25 + Math.random() * 0.75,
        vx: (Math.random() - 0.5) * 0.35,
        alpha: 0.12 + Math.random() * 0.28,
        wobble: Math.random() * Math.PI * 2,
        wobbleSpeed: 0.008 + Math.random() * 0.015,
        life: 0,
        maxLife: 400 + Math.random() * 400
      };
    }

    function initParticles() {
      particles = [];
      const count = Math.min(90, Math.floor((w * h) / 14000));
      for (let i = 0; i < count; i++) particles.push(makeParticle(true));
    }

    function draw() {
      ctx.clearRect(0, 0, w, h);
      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.wobble += p.wobbleSpeed;
        p.x += p.vx + Math.sin(p.wobble) * 0.25;
        p.y -= p.vy;
        p.life += 1;

        // fade near top
        let a = p.alpha;
        if (p.y < h * 0.2) a *= Math.max(0, p.y / (h * 0.2));
        if (p.life < 40) a *= p.life / 40;

        // bubble
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.strokeStyle = `rgba(255, 235, 200, ${a})`;
        ctx.lineWidth = 0.8;
        ctx.stroke();

        // highlight
        ctx.beginPath();
        ctx.arc(p.x - p.r * 0.3, p.y - p.r * 0.3, Math.max(0.4, p.r * 0.25), 0, Math.PI * 2);
        ctx.fillStyle = `rgba(255,255,255, ${a * 0.9})`;
        ctx.fill();

        // reset
        if (p.y < -20 || p.life > p.maxLife || p.x < -30 || p.x > w + 30) {
          particles[i] = makeParticle(false);
        }
      }
      raf = requestAnimationFrame(draw);
    }

    function startBubbles() {
      resize();
      initParticles();
      if (raf) cancelAnimationFrame(raf);
      draw();
    }

    // only run when visible
    let bubblesStarted = false;
    const hero = $('#hero');
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          if (!bubblesStarted) { startBubbles(); bubblesStarted = true; }
          else if (!raf) draw();
        } else {
          if (raf) { cancelAnimationFrame(raf); raf = null; }
        }
      });
    }, { threshold: 0.1 });
    if (hero) obs.observe(hero);

    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => { resize(); initParticles(); }, 150);
    });
  }

  /* ---------- REVEAL ON SCROLL ---------- */
  const revealEls = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const revObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => revObs.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('visible'));
  }

  /* ---------- PRODUCT TABS ---------- */
  const tabBtns = $$('.tab-btn[data-tab]');
  const productCards = $$('.product-card[data-cat]');
  function setTab(cat) {
    tabBtns.forEach(b => {
      const active = b.dataset.tab === cat;
      b.classList.toggle('active', active);
      b.setAttribute('aria-selected', String(active));
    });
    productCards.forEach(card => {
      const match = card.dataset.cat === cat;
      card.style.display = match ? '' : 'none';
      if (match) {
        // re-trigger reveal for nice effect
        card.classList.remove('visible');
        requestAnimationFrame(() => card.classList.add('visible'));
      }
    });
  }
  tabBtns.forEach(btn => btn.addEventListener('click', () => setTab(btn.dataset.tab)));

  // If page has hash #sirops / #sodas, switch tab
  function handleHashTab() {
    const h = (location.hash || '').replace('#', '').toLowerCase();
    if (h === 'sirops' || h === 'sodas') {
      setTab(h);
      const target = $('#produits') || $('#catalogue');
      if (target) {
        setTimeout(() => target.scrollIntoView({behavior:'smooth', block:'start'}), 100);
      }
    }
  }
  window.addEventListener('hashchange', handleHashTab);
  handleHashTab();

  /* ---------- SMOOTH ANCHOR OFFSET ---------- */
  $$('a[href^="#"], a[href*="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
      const href = a.getAttribute('href') || '';
      if (!href.includes('#')) return;
      const hash = href.split('#')[1];
      if (!hash) return;
      const target = document.getElementById(hash);
      if (!target) return;
      // only intercept same-page anchors
      const samePage = href.startsWith('#') || href.startsWith('index.html#') && (location.pathname.endsWith('index.html') || location.pathname.endsWith('/') || location.pathname === '');
      if (!samePage) return;
      e.preventDefault();
      const offset = (header ? header.offsetHeight : 80) + 20;
      const top = target.getBoundingClientRect().top + window.scrollY - offset;
      window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
      history.pushState(null, '', '#' + hash);
    });
  });

  /* ---------- LANGUAGE SWITCHER (basic UI) ---------- */
  const i18n = {
    fr: {
      'nav.home': 'Accueil', 'nav.story': 'Notre Histoire', 'nav.products': 'Nos Produits', 'nav.craft': 'Savoir-faire', 'nav.news': 'Actualités', 'nav.contact': 'Contact',
      'hero.eyebrow': "Depuis 1928 \u2022 Tlemcen",
      'hero.title1': "L'art de la",
      'hero.title2': "soif <em>authentique.</em>",
      'hero.sub': "Faites le plein de saveurs — Authentique, Naturelle … EXQUISE.",
      'hero.cta1': 'Découvrir nos boissons',
      'hero.cta2': 'Notre histoire',
      'hero.scroll': 'Défiler'
    },
    en: {
      'nav.home': 'Home', 'nav.story': 'Our Story', 'nav.products': 'Our Products', 'nav.craft': 'Craftsmanship', 'nav.news': 'News', 'nav.contact': 'Contact',
      'hero.eyebrow': "Since 1928 \u2022 Tlemcen",
      'hero.title1': "The art of",
      'hero.title2': "authentic <em>thirst.</em>",
      'hero.sub': "A burst of flavors — Authentic, Natural … EXQUISE.",
      'hero.cta1': 'Discover our drinks',
      'hero.cta2': 'Our story',
      'hero.scroll': 'Scroll'
    },
    ar: {
      'nav.home': 'الرئيسية', 'nav.story': 'قصتنا', 'nav.products': 'منتجاتنا', 'nav.craft': 'خبرتنا', 'nav.news': 'الأخبار', 'nav.contact': 'اتصل بنا',
      'hero.eyebrow': "منذ 1928 \u2022 تلمسان",
      'hero.title1': "فن",
      'hero.title2': "العطش <em>الأصيل.</em>",
      'hero.sub': "انعم بنكهات أصيلة — طبيعية ومنعشة … إكسيز.",
      'hero.cta1': 'اكتشف مشروباتنا',
      'hero.cta2': 'قصتنا',
      'hero.scroll': 'مرّر'
    }
  };

  function setLang(lang) {
    const dict = i18n[lang] || i18n.fr;
    document.documentElement.lang = lang;
    document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
    $$('.lang-btn').forEach(b => b.classList.toggle('active', b.dataset.lang === lang));
    $$('[data-i18n]').forEach(el => {
      const key = el.dataset.i18n;
      if (dict[key]) {
        // preserve child .line icon in eyebrow
        const line = el.querySelector('.line');
        if (line && key === 'hero.eyebrow') {
          el.innerHTML = '';
          el.appendChild(line);
          el.append(' ' + dict[key]);
        } else {
          el.innerHTML = dict[key];
        }
      }
    });
    // hero sub in FR only per slide; for others set generic
    if (heroSub) {
      if (lang === 'fr') heroSub.textContent = heroSubs[currentSlide] || heroSubs[0];
      else if (lang === 'en') heroSub.textContent = dict['hero.sub'];
      else if (lang === 'ar') heroSub.textContent = dict['hero.sub'];
    }
    try { localStorage.setItem('exquise_lang', lang); } catch(e) {}
  }

  $$('.lang-btn[data-lang]').forEach(btn => {
    btn.addEventListener('click', () => setLang(btn.dataset.lang));
  });
  // restore lang
  try {
    const saved = localStorage.getItem('exquise_lang');
    if (saved && i18n[saved]) setLang(saved);
  } catch(e) {}


  /* ---------- BACK TO TOP ---------- */
  const backToTop = document.getElementById('backToTop');
  if (backToTop) {
    const toggleTop = () => backToTop.classList.toggle('visible', window.scrollY > 500);
    window.addEventListener('scroll', toggleTop, { passive: true });
    toggleTop();
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }
  /* ---------- CONTACT FORM (WP AJAX + mailto fallback) ---------- */
  const form = $('#contactForm');
  const formStatus = $('#formStatus');
  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const data = new FormData(form);
      const name = (data.get('name') || '').toString().trim();
      const email = (data.get('email') || '').toString().trim();
      const message = (data.get('message') || '').toString().trim();
      if (!name || !email || !message) {
        if (formStatus) { formStatus.textContent = 'Merci de renseigner les champs obligatoires.'; formStatus.style.color = '#A65A4A'; }
        return;
      }
      // WordPress AJAX mode
      if (window.EXQUISE_AJAX && EXQUISE_AJAX.url) {
        try {
          if (formStatus) { formStatus.textContent = 'Envoi en cours...'; formStatus.style.color = '#6A7A55'; }
          data.append('action', 'exquise_contact');
          data.append('nonce', EXQUISE_AJAX.nonce || '');
          const res = await fetch(EXQUISE_AJAX.url, { method: 'POST', body: data, credentials: 'same-origin' });
          const json = await res.json();
          if (formStatus) {
            formStatus.textContent = json.message || (json.ok ? 'Message envoyé.' : 'Erreur.');
            formStatus.style.color = json.ok ? '#6A7A55' : '#A65A4A';
          }
          if (json.ok) form.reset();
          return;
        } catch (err) {
          if (formStatus) { formStatus.textContent = "Erreur réseau. Tentative via votre client mail..."; formStatus.style.color = '#A65A4A'; }
        }
      }
      // mailto fallback (static version)
      const subject = encodeURIComponent("Contact site web — L'EXQUISE 1928");
      const bodyText = encodeURIComponent(`Nom: ${name}\nEmail: ${email}\nTéléphone: ${(data.get('phone')||'')}\nSujet: ${(data.get('subject')||'')}\n\nMessage:\n${message}`);
      if (formStatus) { formStatus.textContent = "Votre message est prêt. Votre client mail va s'ouvrir."; formStatus.style.color = '#6A7A55'; }
      window.location.href = `mailto:contact@exquise1928.com?subject=${subject}&body=${bodyText}`;
    });
  }

})();
