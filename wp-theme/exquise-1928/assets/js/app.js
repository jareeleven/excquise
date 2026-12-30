/**
 * L'EXQUISE 1928 — Interactions
 * Intro, hero slider, bubbles canvas, reveals, tabs, nav, lang.
 */
(() => {
  const $ = (s, ctx = document) => ctx.querySelector(s);
  const $$ = (s, ctx = document) => Array.from(ctx.querySelectorAll(s));

  function getLang(){ return (document.documentElement.lang || localStorage.getItem('exquise_lang') || 'fr'); }


  const heroSubsByLang = {
  "fr": [
    "Soda Orange — L'éclat méditerranéen, intense et rafraîchissant.",
    "Soda Citron — Une fraîcheur pétillante, vive et naturelle.",
    "Soda Pomme Verte — Le croquant fruité, léger et désaltérant.",
    "Soda Cassis — L'intensité fruitée, profonde et gourmande.",
    "Soda Pomme Rouge — La douceur fruitée, généreuse et rafraîchissante.",
    "Soda Bitter — Le caractère affirmé, entre amertume et élégance."
  ],
  "en": [
    "Orange Soda — A Mediterranean burst, intense and refreshing.",
    "Lemon Soda — A sparkling freshness, lively and natural.",
    "Green Apple Soda — Crisp, fruity, light and thirst-quenching.",
    "Blackcurrant Soda — Deep, fruity intensity with a gourmet touch.",
    "Red Apple Soda — Fruity sweetness, generous and refreshing.",
    "Bitter Soda — A bold character, between bitterness and elegance."
  ],
  "ar": [
    "صودا البرتقال — إشراقة متوسطية، مكثفة ومنعشة.",
    "صودا الليمون — انتعاش فوار، حي وطبيعي.",
    "صودا التفاح الأخضر — قرمشة فاكهية، خفيفة ومرطبة.",
    "صودا الكشمش الأسود — كثافة فاكهية عميقة ولذيذة.",
    "صودا التفاح الأحمر — حلاوة فاكهية سخية ومنعشة.",
    "صودا بيتر — طابع قوي، بين المرارة والأناقة."
  ]
};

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
        const lang = (typeof getLang==='function'?getLang():(document.documentElement.lang||'fr'));
        const subs = heroSubsByLang[lang] || heroSubsByLang.fr;
        const fromSlide = (lang === 'fr' && slides[currentSlide] && slides[currentSlide].dataset) ? slides[currentSlide].dataset.label : null;
        heroSub.textContent = fromSlide || subs[currentSlide] || subs[0];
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
      const lang = (typeof getLang==='function'?getLang():(document.documentElement.lang||'fr'));
      const subs = heroSubsByLang[lang] || heroSubsByLang.fr;
      heroSub.textContent = (lang === 'fr' && slides[0] && slides[0].dataset && slides[0].dataset.label) ? slides[0].dataset.label : (subs[0] || '');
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
  /* ---------- LANGUAGE SWITCHER (complete) ---------- */
  const i18n = {
  "fr": {
    "nav.home": "Accueil",
    "nav.story": "Notre Histoire",
    "nav.products": "Nos Produits",
    "nav.craft": "Savoir-faire",
    "nav.news": "Actualités",
    "nav.contact": "Contact",
    "hero.eyebrow": "Depuis 1928 • Tlemcen",
    "hero.title1": "L'art de la",
    "hero.title2": "soif <em>authentique.</em>",
    "hero.sub": "Faites le plein de saveurs — Authentique, Naturelle … EXQUISE.",
    "hero.cta1": "Découvrir nos boissons",
    "hero.cta2": "Notre histoire",
    "hero.scroll": "Défiler",
    "hero.note": "L'authenticité depuis 1928",
    "eyebrow.since": "Depuis 1928 • Tlemcen",
    "stat.founded": "Fondée à Tlemcen",
    "stat.years": "Années d'expérience",
    "stat.recipes": "Recettes iconiques",
    "label.marque": "La marque",
    "title.marque": "Presque un siècle de passion &amp; de goût.",
    "label.visual": "Expérience visuelle",
    "title.visual": "L'éclat du goût.",
    "lead.visual": "Chaque saveur L'EXQUISE est une explosion de fraîcheur, de couleur et de plaisir.",
    "label.creations": "Nos créations",
    "title.creations": "Des saveurs qui marquent les esprits.",
    "lead.creations": "Des boissons gazeuses iconiques aux sirops authentiques, chaque recette L'EXQUISE est une invitation au plaisir.",
    "tab.sodas": "Sodas",
    "tab.syrups": "Sirops",
    "label.promise": "La promesse L'EXQUISE",
    "title.promise": "« Authentique, naturelle, pétillante de vie. »",
    "lead.promise": "De la source à la bouteille, chaque gorgée perpétue un savoir-faire né à Tlemcen en 1928.",
    "label.craft": "Notre savoir-faire",
    "title.craft": "La qualité comme héritage.",
    "lead.craft": "Depuis plusieurs générations, l'EXQUISE cultive sa notoriété et adapte ses procédés de fabrication aux dernières technologies, tout en respectant mère Nature.",
    "label.news": "Actualités",
    "title.news": "La vie de la marque.",
    "lead.news": "Nouveautés, événements et moments forts qui font battre le cœur d'L'EXQUISE.",
    "label.partners": "Distributeurs &amp; partenaires",
    "title.partners": "Grandissons ensemble.",
    "lead.partners": "Vous êtes distributeur, revendeur ou professionnel ? Rejoignez le réseau L'EXQUISE et partagez une marque authentique, aimée depuis 1928.",
    "story.p1": "C'est depuis presque un siècle que l'entreprise familiale l'EXQUISE se passionne sans limites pour les procédés de fabrication des boissons rafraîchissantes, partant des plus classiques aux plus raffinés. En étroite relation avec la nature et ses merveilles, l'EXQUISE tient à rester fidèle à l'authenticité de ses recettes et à la noblesse de ses produits.",
    "story.p2": "Ayant débuté avec le volet des boissons gazeuses, l'éventail des produits l'EXQUISE n'a cessé de croître et s'est enrichi de nouvelles gammes, comme celle des sirops, issus de la plus méticuleuse sélection d'arômes naturels et d'extraits de fruits.",
    "story.p3": "Établie à Tlemcen, l'entreprise s'est durablement implantée dans le cœur de ses concitoyens, sans jamais perdre sa verve, sa jeunesse et son exotisme.",
    "story.cta": "Découvrir notre histoire",
    "value.auth.title": "Authentique",
    "value.auth.text": "Des recettes fidèles à l'esprit originel.",
    "value.qual.title": "Qualité",
    "value.qual.text": "Une exigence permanente, de la source à la bouteille.",
    "prod.discover": "Découvrir",
    "prod.ananas.name": "Ananas",
    "prod.ananas.tag": "Tropical &amp; fruité",
    "prod.ananas.desc": "Exotique, fruitée et intense — une invitation au voyage.",
    "prod.fraise.name": "Fraise",
    "prod.fraise.tag": "Fruits rouges",
    "prod.fraise.desc": "La douceur des fruits rouges, le bonheur du printemps.",
    "prod.citron.name": "Citron",
    "prod.citron.tag": "Agrumes &amp; fraîcheur",
    "prod.citron.desc": "Pétillante et intense, l'essence du rafraîchissement.",
    "prod.orange.name": "Orange",
    "prod.orange.tag": "Méditerranéen",
    "prod.orange.desc": "Classique et indémodable, le goût de notre enfance.",
    "prod.pommev.name": "Pomme Verte",
    "prod.pommev.tag": "Vif &amp; fruité",
    "prod.pommev.desc": "Léger et goûteux, un juste équilibre de fraîcheur.",
    "prod.nature.name": "Nature",
    "prod.nature.tag": "L'original",
    "prod.nature.desc": "Artisanal, à base d'extrait naturel de citron. Un classique.",
    "prod.sirop.fraise.desc": "La douceur des fruits rouges, finement préparée.",
    "prod.sirop.citron.desc": "La citronnade idéale pour les longues journées d'été.",
    "prod.sirop.menthe.name": "Menthe",
    "prod.sirop.menthe.tag": "Fraîcheur intense",
    "prod.sirop.menthe.desc": "Macéré depuis la menthe fraîche, un classique rafraîchissant.",
    "prod.sirop.grenadine.name": "Grenadine",
    "prod.sirop.grenadine.tag": "Gourmand &amp; fruité",
    "prod.sirop.grenadine.desc": "Un sirop d'une rare finesse, apprécié des connaisseurs.",
    "prod.sirop.peche.name": "Pêche",
    "prod.sirop.peche.tag": "Velouté &amp; solaire",
    "prod.sirop.peche.desc": "La saveur ensoleillée de l'été, douce et délicieuse.",
    "prod.sirop.cassis.name": "Cassis",
    "prod.sirop.cassis.tag": "Intense &amp; fruité",
    "prod.sirop.cassis.desc": "Des baies méticuleusement sélectionnées, un arôme unique.",
    "catalog.note": "9 sodas • 11 sirops • L'authenticité L'EXQUISE",
    "craft.water.title": "Une eau d'exception",
    "craft.water.text": "Puisée directement dans une nappe phréatique à 260m de profondeur, indemne de toute pollution, puis traitée avec un suivi sanitaire permanent.",
    "craft.process.title": "Monitoring du process",
    "craft.process.text": "Un contrôle continu de la production, de l'approvisionnement en matières premières jusqu'à la commercialisation des produits finis.",
    "craft.commit.title": "Engagement qualité",
    "craft.commit.text": "L'EXQUISE s'est engagée dans la démarche HACCP, un système de gestion conçu pour garantir la sécurité alimentaire et la qualité de l'eau.",
    "craft.haccp": "Démarche HACCP • sécurité alimentaire &amp; contrôle de la qualité de l'eau.",
    "news.1.date": "01 Janvier 2023",
    "news.1.title": "Bonne année 2023",
    "news.1.text": "A l'occasion de la nouvelle année, nous vous présentons nos meilleurs vœux de bonheur, santé et réussite.",
    "news.2.date": "02 Décembre 2018",
    "news.2.title": "Lancement du nouveau site",
    "news.2.text": "L'entreprise L'EXQUISE vous accueille sur sa nouvelle plate-forme web, à l'occasion de la célébration des 90 ans de son existence.",
    "news.3.date": "09 Avril 2017",
    "news.3.title": "Participation au salon \"Djazagro 2017\"",
    "news.3.text": "L'entreprise l'EXQUISE a exposé son éventail de produits et ses dernières innovations au salon Djazagro.",
    "contact.city": "Tlemcen, Algérie",
    "contact.call": "Appeler",
    "contact.write": "Nous écrire",
    "partners.cta": "Devenir partenaire",
    "footer.tagline": "Authentique, naturelle, pétillante. Une marque de Tlemcen depuis 1928.",
    "footer.nav": "Navigation",
    "footer.products": "Produits",
    "footer.address": "Adresse",
    "footer.phone": "Téléphone",
    "footer.rights": "© 2026 L'EXQUISE — NCA Rouiba. Tous droits réservés.",
    "footer.made": "Fièrement fabriqué à Tlemcen, Algérie.",
    "pp.eyebrow": "Nos créations",
    "pp.title": "Nos Produits",
    "pp.lead": "Des boissons gazeuses iconiques aux sirops authentiques, chaque recette L'EXQUISE est une invitation au plaisir.",
    "pp.sodas": "Sodas",
    "pp.sirops": "Sirops",
    "ph.eyebrow": "Notre histoire",
    "ph.title": "Depuis 1928, un goût authentique.",
    "ph.p1": "C'est depuis presque un siècle que l'entreprise familiale l'EXQUISE se passionne sans limites pour les procédés de fabrication des boissons rafraîchissantes, partant des plus classiques aux plus raffinés.",
    "ph.p2": "Ayant débuté avec le volet des boissons gazeuses, l'éventail des produits l'EXQUISE n'a cessé de croître et s'est enrichi de nouvelles gammes, comme celle des sirops, issus de la plus méticuleuse sélection d'arômes naturels et d'extraits de fruits.",
    "ph.p3": "Établie à Tlemcen, l'entreprise s'est durablement implantée dans le cœur de ses concitoyens, sans jamais perdre sa verve, sa jeunesse et son exotisme.",
    "ph.cta": "Voir nos produits",
    "pc.eyebrow": "Contact &amp; Partenaires",
    "pc.title": "Grandissons ensemble.",
    "pc.lead": "Vous êtes distributeur, revendeur ou professionnel ? Rejoignez le réseau L'EXQUISE et partagez une marque authentique, aimée depuis 1928.",
    "form.name": "Nom / Société",
    "form.email": "Email",
    "form.phone": "Téléphone",
    "form.subject": "Sujet",
    "form.message": "Message",
    "form.send": "Envoyer le message",
    "form.opt.dist": "Devenir distributeur",
    "form.opt.partner": "Partenariat",
    "form.opt.info": "Information produits",
    "form.opt.other": "Autre",
    "prod.ananas.name": "Ananas",
    "prod.fraise.name": "Fraise",
    "prod.citron.name": "Citron",
    "prod.orange.name": "Orange",
    "prod.pommev.name": "Pomme Verte",
    "prod.nature.name": "Nature",
    "prod.sirop.menthe.name": "Menthe",
    "prod.sirop.grenadine.name": "Grenadine",
    "prod.sirop.peche.name": "Pêche",
    "prod.sirop.cassis.name": "Cassis",
    "prod.pommer.name": "Pomme Rouge",
    "prod.bitter.name": "Bitter",
    "ph.name": "Votre nom",
    "ph.email": "votre@email.com",
    "ph.phone": "+213 ...",
    "ph.message": "Comment pouvons-nous vous aider ?"
  },
  "en": {
    "nav.home": "Home",
    "nav.story": "Our Story",
    "nav.products": "Our Products",
    "nav.craft": "Craftsmanship",
    "nav.news": "News",
    "nav.contact": "Contact",
    "hero.eyebrow": "Since 1928 • Tlemcen",
    "hero.title1": "The art of",
    "hero.title2": "authentic <em>thirst.</em>",
    "hero.sub": "A burst of flavors — Authentic, Natural … EXQUISE.",
    "hero.cta1": "Discover our drinks",
    "hero.cta2": "Our story",
    "hero.scroll": "Scroll",
    "hero.note": "Authenticity since 1928",
    "eyebrow.since": "Since 1928 • Tlemcen",
    "stat.founded": "Founded in Tlemcen",
    "stat.years": "Years of experience",
    "stat.recipes": "Iconic recipes",
    "label.marque": "The brand",
    "title.marque": "Almost a century of passion &amp; taste.",
    "label.visual": "Visual experience",
    "title.visual": "The brilliance of taste.",
    "lead.visual": "Every L'EXQUISE flavor is an explosion of freshness, color and pleasure.",
    "label.creations": "Our creations",
    "title.creations": "Flavors that leave a mark.",
    "lead.creations": "From iconic sodas to authentic syrups, every L'EXQUISE recipe is an invitation to pleasure.",
    "tab.sodas": "Sodas",
    "tab.syrups": "Syrups",
    "label.promise": "The L'EXQUISE promise",
    "title.promise": "“Authentic, natural, sparkling with life.”",
    "lead.promise": "From source to bottle, every sip carries on a know-how born in Tlemcen in 1928.",
    "label.craft": "Our craftsmanship",
    "title.craft": "Quality as a heritage.",
    "lead.craft": "For generations, L'EXQUISE has built its reputation and adapted its production methods to the latest technologies, while respecting Mother Nature.",
    "label.news": "News",
    "title.news": "Life of the brand.",
    "lead.news": "News, events and highlights that make the heart of L'EXQUISE beat.",
    "label.partners": "Distributors &amp; partners",
    "title.partners": "Let's grow together.",
    "lead.partners": "Are you a distributor, reseller or professional? Join the L'EXQUISE network and share an authentic brand, loved since 1928.",
    "story.p1": "For almost a century, the family business L'EXQUISE has been passionately devoted to crafting refreshing beverages, from the most classic to the most refined. In close harmony with nature and its wonders, L'EXQUISE remains faithful to the authenticity of its recipes and the nobility of its products.",
    "story.p2": "Starting with soft drinks, the L'EXQUISE range has continued to grow and has been enriched with new lines, such as syrups, made from the most meticulous selection of natural aromas and fruit extracts.",
    "story.p3": "Based in Tlemcen, the company has earned a lasting place in the hearts of its fellow citizens, without ever losing its spirit, youth and exotic character.",
    "story.cta": "Discover our story",
    "value.auth.title": "Authentic",
    "value.auth.text": "Recipes faithful to the original spirit.",
    "value.qual.title": "Quality",
    "value.qual.text": "A constant standard, from source to bottle.",
    "prod.discover": "Discover",
    "prod.ananas.name": "Pineapple",
    "prod.ananas.tag": "Tropical &amp; fruity",
    "prod.ananas.desc": "Exotic, fruity and intense — an invitation to travel.",
    "prod.fraise.name": "Strawberry",
    "prod.fraise.tag": "Red berries",
    "prod.fraise.desc": "The sweetness of red berries, the joy of spring.",
    "prod.citron.name": "Lemon",
    "prod.citron.tag": "Citrus &amp; freshness",
    "prod.citron.desc": "Sparkling and intense, the essence of refreshment.",
    "prod.orange.name": "Orange",
    "prod.orange.tag": "Mediterranean",
    "prod.orange.desc": "Classic and timeless, the taste of our childhood.",
    "prod.pommev.name": "Green Apple",
    "prod.pommev.tag": "Crisp &amp; fruity",
    "prod.pommev.desc": "Light and tasty, a perfect balance of freshness.",
    "prod.nature.name": "Nature",
    "prod.nature.tag": "The original",
    "prod.nature.desc": "Handcrafted, made with natural lemon extract. A classic.",
    "prod.sirop.fraise.desc": "The sweetness of red berries, finely crafted.",
    "prod.sirop.citron.desc": "The ideal lemonade for long summer days.",
    "prod.sirop.menthe.name": "Mint",
    "prod.sirop.menthe.tag": "Intense freshness",
    "prod.sirop.menthe.desc": "Macerated from fresh mint, a refreshing classic.",
    "prod.sirop.grenadine.name": "Grenadine",
    "prod.sirop.grenadine.tag": "Rich &amp; fruity",
    "prod.sirop.grenadine.desc": "A syrup of rare finesse, appreciated by connoisseurs.",
    "prod.sirop.peche.name": "Peach",
    "prod.sirop.peche.tag": "Smooth &amp; sunny",
    "prod.sirop.peche.desc": "The sunny taste of summer, sweet and delicious.",
    "prod.sirop.cassis.name": "Blackcurrant",
    "prod.sirop.cassis.tag": "Intense &amp; fruity",
    "prod.sirop.cassis.desc": "Meticulously selected berries, a unique aroma.",
    "catalog.note": "9 sodas • 11 syrups • L'EXQUISE authenticity",
    "craft.water.title": "Exceptional water",
    "craft.water.text": "Drawn directly from an aquifer 260m deep, free from any pollution, then treated with continuous sanitary monitoring.",
    "craft.process.title": "Process monitoring",
    "craft.process.text": "Continuous control of production, from raw material sourcing to the marketing of finished products.",
    "craft.commit.title": "Quality commitment",
    "craft.commit.text": "L'EXQUISE has committed to the HACCP approach, a management system designed to ensure food safety and water quality.",
    "craft.haccp": "HACCP approach • food safety &amp; water quality control.",
    "news.1.date": "January 1, 2023",
    "news.1.title": "Happy New Year 2023",
    "news.1.text": "On the occasion of the new year, we wish you happiness, health and success.",
    "news.2.date": "December 2, 2018",
    "news.2.title": "New website launch",
    "news.2.text": "L'EXQUISE welcomes you to its new website, celebrating 90 years of existence.",
    "news.3.date": "April 9, 2017",
    "news.3.title": "Participation in \"Djazagro 2017\"",
    "news.3.text": "L'EXQUISE showcased its range of products and latest innovations at the Djazagro trade show.",
    "contact.city": "Tlemcen, Algeria",
    "contact.call": "Call",
    "contact.write": "Write to us",
    "partners.cta": "Become a partner",
    "footer.tagline": "Authentic, natural, sparkling. A Tlemcen brand since 1928.",
    "footer.nav": "Navigation",
    "footer.products": "Products",
    "footer.address": "Address",
    "footer.phone": "Phone",
    "footer.rights": "© 2026 L'EXQUISE — NCA Rouiba. All rights reserved.",
    "footer.made": "Proudly made in Tlemcen, Algeria.",
    "pp.eyebrow": "Our creations",
    "pp.title": "Our Products",
    "pp.lead": "From iconic sodas to authentic syrups, every L'EXQUISE recipe is an invitation to pleasure.",
    "pp.sodas": "Sodas",
    "pp.sirops": "Syrups",
    "ph.eyebrow": "Our story",
    "ph.title": "Since 1928, an authentic taste.",
    "ph.p1": "For almost a century, the family business L'EXQUISE has been passionately devoted to crafting refreshing beverages, from the most classic to the most refined.",
    "ph.p2": "Starting with soft drinks, the L'EXQUISE range has continued to grow and has been enriched with new lines, such as syrups, made from the most meticulous selection of natural aromas and fruit extracts.",
    "ph.p3": "Based in Tlemcen, the company has earned a lasting place in the hearts of its fellow citizens, without ever losing its spirit, youth and exotic character.",
    "ph.cta": "See our products",
    "pc.eyebrow": "Contact &amp; Partners",
    "pc.title": "Let's grow together.",
    "pc.lead": "Are you a distributor, reseller or professional? Join the L'EXQUISE network and share an authentic brand, loved since 1928.",
    "form.name": "Name / Company",
    "form.email": "Email",
    "form.phone": "Phone",
    "form.subject": "Subject",
    "form.message": "Message",
    "form.send": "Send message",
    "form.opt.dist": "Become a distributor",
    "form.opt.partner": "Partnership",
    "form.opt.info": "Product information",
    "form.opt.other": "Other"
  },
  "ar": {
    "nav.home": "الرئيسية",
    "nav.story": "قصتنا",
    "nav.products": "منتجاتنا",
    "nav.craft": "خبرتنا",
    "nav.news": "الأخبار",
    "nav.contact": "اتصل بنا",
    "hero.eyebrow": "منذ 1928 • تلمسان",
    "hero.title1": "فن",
    "hero.title2": "العطش <em>الأصيل.</em>",
    "hero.sub": "فيض من النكهات — أصيلة، طبيعية … إكسكيز.",
    "hero.cta1": "اكتشف مشروباتنا",
    "hero.cta2": "قصتنا",
    "hero.scroll": "مرّر",
    "hero.note": "الأصالة منذ 1928",
    "eyebrow.since": "منذ 1928 • تلمسان",
    "stat.founded": "تأسست في تلمسان",
    "stat.years": "سنوات من الخبرة",
    "stat.recipes": "وصفات أيقونية",
    "label.marque": "العلامة",
    "title.marque": "قرن تقريبًا من الشغف والمذاق.",
    "label.visual": "تجربة بصرية",
    "title.visual": "بريق المذاق.",
    "lead.visual": "كل نكهة من إكسكيز هي انفجار من الانتعاش واللون والمتعة.",
    "label.creations": "إبداعاتنا",
    "title.creations": "نكهات تترك أثرًا.",
    "lead.creations": "من المشروبات الغازية الأيقونية إلى الشرابات الأصيلة، كل وصفة من إكسكيز دعوة للمتعة.",
    "tab.sodas": "مشروبات غازية",
    "tab.syrups": "شرابات",
    "label.promise": "وعد إكسكيز",
    "title.promise": "« أصيلة، طبيعية، مليئة بالحياة. »",
    "lead.promise": "من المنبع إلى القنينة، كل رشفة تواصل خبرة وُلدت في تلمسان سنة 1928.",
    "label.craft": "خبرتنا",
    "title.craft": "الجودة إرثٌ لنا.",
    "lead.craft": "منذ أجيال، تعمل إكسكيز على ترسيخ سمعتها وتكييف عمليات إنتاجها مع أحدث التقنيات، مع احترام الطبيعة.",
    "label.news": "الأخبار",
    "title.news": "حياة العلامة.",
    "lead.news": "جديد العلامة والفعاليات واللحظات المميزة التي تنبض بها إكسكيز.",
    "label.partners": "الموزعون والشركاء",
    "title.partners": "لننمو معًا.",
    "lead.partners": "هل أنت موزع أو بائع أو مهني؟ انضم إلى شبكة إكسكيز وشارك علامة أصيلة محبوبة منذ 1928.",
    "story.p1": "منذ ما يقارب قرنًا، والشركة العائلية إكسكيز شغوفة بلا حدود بطرق تصنيع المشروبات المنعشة، من الأكثر كلاسيكية إلى الأكثر رقيًا. وفي علاقة وثيقة مع الطبيعة وروائعها، تحرص إكسكيز على البقاء وفية لأصالة وصفاتها ونبل منتجاتها.",
    "story.p2": "بعد أن بدأت بمجال المشروبات الغازية، لم تتوقف مجموعة منتجات إكسكيز عن النمو وتوسعت بإضافات جديدة مثل الشرابات، المصنوعة من أدق أنواع النكهات الطبيعية ومستخلصات الفواكه.",
    "story.p3": "ومقرها تلمسان، رسخت الشركة مكانتها في قلوب مواطنيها، دون أن تفقد أبدًا حيويتها وشبابها وطابعها المميز.",
    "story.cta": "اكتشف قصتنا",
    "value.auth.title": "أصيلة",
    "value.auth.text": "وصفات وفية للروح الأصلية.",
    "value.qual.title": "الجودة",
    "value.qual.text": "معيار دائم، من المنبع إلى القنينة.",
    "prod.discover": "اكتشف",
    "prod.ananas.name": "أناناس",
    "prod.ananas.tag": "استوائي وفاكهي",
    "prod.ananas.desc": "نكهة استوائية غنية ومكثفة — دعوة للسفر.",
    "prod.fraise.name": "فراولة",
    "prod.fraise.tag": "فواكه حمراء",
    "prod.fraise.desc": "حلاوة الفواكه الحمراء، وفرحة الربيع.",
    "prod.citron.name": "ليمون",
    "prod.citron.tag": "حمضيات وانتعاش",
    "prod.citron.desc": "منعشة ومكثفة، جوهر الانتعاش.",
    "prod.orange.name": "برتقال",
    "prod.orange.tag": "متوسطي",
    "prod.orange.desc": "كلاسيكية وخالدة، مذاق طفولتنا.",
    "prod.pommev.name": "تفاح أخضر",
    "prod.pommev.tag": "منعش وفاكهي",
    "prod.pommev.desc": "خفيفة ولذيذة، توازن مثالي من الانتعاش.",
    "prod.nature.name": "طبيعي",
    "prod.nature.tag": "الأصلي",
    "prod.nature.desc": "حرفي، مصنوع من مستخلص الليمون الطبيعي. كلاسيكي.",
    "prod.sirop.fraise.desc": "حلاوة الفواكه الحمراء، محضّرة بعناية.",
    "prod.sirop.citron.desc": "الليمونادة المثالية لأيام الصيف الطويلة.",
    "prod.sirop.menthe.name": "نعناع",
    "prod.sirop.menthe.tag": "انتعاش قوي",
    "prod.sirop.menthe.desc": "منقوع من النعناع الطازج، كلاسيكي منعش.",
    "prod.sirop.grenadine.name": "غرينادين",
    "prod.sirop.grenadine.tag": "شهي وفاكهي",
    "prod.sirop.grenadine.desc": "شراب ذو رقة نادرة، يقدّره الذواقة.",
    "prod.sirop.peche.name": "خوخ",
    "prod.sirop.peche.tag": "ناعم ومشمّس",
    "prod.sirop.peche.desc": "مذاق الصيف المشمس، حلو ولذيذ.",
    "prod.sirop.cassis.name": "الكشمش الأسود",
    "prod.sirop.cassis.tag": "مكثف وفاكهي",
    "prod.sirop.cassis.desc": "ثمار مختارة بعناية، نكهة فريدة.",
    "catalog.note": "9 مشروبات غازية • 11 شرابًا • أصالة إكسكيز",
    "craft.water.title": "ماء استثنائي",
    "craft.water.text": "مستخرج مباشرة من طبقة مائية جوفية على عمق 260 مترًا، خالٍ من أي تلوث، ثم يُعالَج مع متابعة صحية دائمة.",
    "craft.process.title": "مراقبة العملية الإنتاجية",
    "craft.process.text": "مراقبة مستمرة للإنتاج، من توريد المواد الأولية إلى تسويق المنتجات النهائية.",
    "craft.commit.title": "التزام بالجودة",
    "craft.commit.text": "انخرطت إكسكيز في نهج HACCP، وهو نظام إدارة مصمم لضمان سلامة الغذاء وجودة المياه.",
    "craft.haccp": "نهج HACCP • سلامة غذائية ومراقبة جودة المياه.",
    "news.1.date": "01 يناير 2023",
    "news.1.title": "سنة سعيدة 2023",
    "news.1.text": "بمناسبة السنة الجديدة، نتقدم لكم بأطيب الأمنيات بالسعادة والصحة والنجاح.",
    "news.2.date": "02 ديسمبر 2018",
    "news.2.title": "إطلاق الموقع الجديد",
    "news.2.text": "تستقبلكم شركة إكسكيز على منصتها الإلكترونية الجديدة بمناسبة الاحتفال بمرور 90 عامًا على تأسيسها.",
    "news.3.date": "09 أبريل 2017",
    "news.3.title": "المشاركة في صالون \"Djazagro 2017\"",
    "news.3.text": "عرضت شركة إكسكيز مجموعتها من المنتجات وآخر ابتكاراتها في صالون دجازاغرو.",
    "contact.city": "تلمسان، الجزائر",
    "contact.call": "اتصل",
    "contact.write": "راسلنا",
    "partners.cta": "كن شريكًا",
    "footer.tagline": "أصيلة، طبيعية، منعشة. علامة من تلمسان منذ 1928.",
    "footer.nav": "التنقل",
    "footer.products": "المنتجات",
    "footer.address": "العنوان",
    "footer.phone": "الهاتف",
    "footer.rights": "© 2026 إكسكيز — NCA رويبة. جميع الحقوق محفوظة.",
    "footer.made": "صُنع بفخر في تلمسان، الجزائر.",
    "pp.eyebrow": "إبداعاتنا",
    "pp.title": "منتجاتنا",
    "pp.lead": "من المشروبات الغازية الأيقونية إلى الشرابات الأصيلة، كل وصفة من إكسكيز دعوة للمتعة.",
    "pp.sodas": "مشروبات غازية",
    "pp.sirops": "شرابات",
    "ph.eyebrow": "قصتنا",
    "ph.title": "منذ 1928، مذاق أصيل.",
    "ph.p1": "منذ ما يقارب قرنًا، والشركة العائلية إكسكيز شغوفة بلا حدود بطرق تصنيع المشروبات المنعشة، من الأكثر كلاسيكية إلى الأكثر رقيًا.",
    "ph.p2": "بعد أن بدأت بمجال المشروبات الغازية، لم تتوقف مجموعة منتجات إكسكيز عن النمو وتوسعت بإضافات جديدة مثل الشرابات، المصنوعة من أدق أنواع النكهات الطبيعية ومستخلصات الفواكه.",
    "ph.p3": "ومقرها تلمسان، رسخت الشركة مكانتها في قلوب مواطنيها، دون أن تفقد أبدًا حيويتها وشبابها وطابعها المميز.",
    "ph.cta": "اطلع على منتجاتنا",
    "pc.eyebrow": "التواصل والشركاء",
    "pc.title": "لننمو معًا.",
    "pc.lead": "هل أنت موزع أو بائع أو مهني؟ انضم إلى شبكة إكسكيز وشارك علامة أصيلة محبوبة منذ 1928.",
    "form.name": "الاسم / الشركة",
    "form.email": "البريد الإلكتروني",
    "form.phone": "الهاتف",
    "form.subject": "الموضوع",
    "form.message": "الرسالة",
    "form.send": "إرسال الرسالة",
    "form.opt.dist": "أصبح موزعًا",
    "form.opt.partner": "شراكة",
    "form.opt.info": "معلومات عن المنتجات",
    "form.opt.other": "أخرى"
  }
};

  function setLang(lang) {
    const dict = i18n[lang] || i18n.fr;
    document.documentElement.lang = lang;
    document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
    document.body.classList.toggle('lang-ar', lang === 'ar');
    $$('.lang-btn').forEach(b => b.classList.toggle('active', b.dataset.lang === lang));
    $$('[data-i18n]').forEach(el => {
      const key = el.dataset.i18n;
      if (dict[key] !== undefined) {
        // preserve child .line icon in eyebrow
        const line = el.querySelector('.line');
        if (line && (key === 'hero.eyebrow' || key === 'eyebrow.since')) {
          el.innerHTML = '';
          el.appendChild(line);
          el.append(' ' + dict[key]);
        } else {
          el.innerHTML = dict[key];
        }
      }
    });
    // placeholders
    $$('[data-i18n-placeholder]').forEach(el => {
      const key = el.dataset.i18nPlaceholder;
      if (dict[key]) el.setAttribute('placeholder', dict[key]);
    });
    // hero sub per slide/lang
    if (heroSub) {
      const subs = heroSubsByLang[lang] || heroSubsByLang.fr;
      heroSub.textContent = subs[currentSlide] || subs[0] || '';
    }
    // html lang attr on select options / labels that need translation are handled via data-i18n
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
      const lang = (typeof getLang==='function') ? getLang() : 'fr';
      const msgs = {
        fr:{required:'Merci de renseigner les champs obligatoires.',sending:'Envoi en cours...'},
        en:{required:'Please fill in the required fields.',sending:'Sending...'},
        ar:{required:'يرجى ملء الحقول الإلزامية.',sending:'جارٍ الإرسال...'}
      };
      const M = msgs[lang] || msgs.fr;
      if (!name || !email || !message) {
        if (formStatus) { formStatus.textContent = M.required; formStatus.style.color = '#A65A4A'; }
        return;
      }
      // WordPress AJAX mode
      if (window.EXQUISE_AJAX && EXQUISE_AJAX.url) {
        try {
          if (formStatus) { formStatus.textContent = M.sending; formStatus.style.color = '#6A7A55'; }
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
