(function () {
  var html = document.documentElement;
  var theme = localStorage.getItem('theme') || 'dark';
  html.setAttribute('data-theme', theme);

  var themeBtn = document.getElementById('themeBtn');
  if (themeBtn) themeBtn.onclick = function () {
    var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
  };

  var toggle = document.getElementById('navToggle');
  var links = document.getElementById('navLinks');
  if (toggle && links) {
    toggle.onclick = function () { links.classList.toggle('open'); };
    links.querySelectorAll('a').forEach(function (a) {
      a.onclick = function () { links.classList.remove('open'); };
    });
  }

  var track = document.getElementById('projetsTrack');
  var cat = 'ecole', annee = '1', idx = 0;

  function visibles() {
    return track ? Array.from(track.querySelectorAll('.projet-card')).filter(function (c) { return !c.hidden; }) : [];
  }

  function carousel() {
    if (!track) return;
    var cards = visibles();
    if (!cards.length) return;
    if (idx >= cards.length) idx = cards.length - 1;
    if (idx < 0) idx = 0;
    cards.forEach(function (c, i) { c.classList.toggle('is-center', i === idx); });
    var vp = track.parentElement;
    var max = Math.max(0, track.scrollWidth - vp.clientWidth);
    var off = idx === 0 ? 0 : idx === cards.length - 1 ? max : Math.max(0, Math.min(cards[idx].offsetLeft - (vp.clientWidth / 2 - cards[idx].offsetWidth / 2), max));
    track.style.transform = 'translateX(' + (-off) + 'px)';
    var p = document.getElementById('projetsPrev'), n = document.getElementById('projetsNext');
    if (p) p.disabled = idx === 0 || cards.length <= 1;
    if (n) n.disabled = idx === cards.length - 1 || cards.length <= 1;
  }

  function filtres() {
    document.querySelectorAll('.projet-card').forEach(function (c) {
      c.hidden = !(c.dataset.cat === cat && (cat !== 'ecole' || c.dataset.annee === annee));
    });
    idx = 0;
    carousel();
  }

  document.querySelectorAll('.filtre').forEach(function (b) {
    b.onclick = function () {
      document.querySelectorAll('.filtre').forEach(function (x) { x.classList.remove('active'); });
      b.classList.add('active');
      cat = b.dataset.cat;
      var w = document.getElementById('filtresAnnee');
      if (w) w.hidden = cat !== 'ecole';
      filtres();
    };
  });

  document.querySelectorAll('.filtre-annee').forEach(function (b) {
    b.onclick = function () {
      document.querySelectorAll('.filtre-annee').forEach(function (x) { x.classList.remove('active'); });
      b.classList.add('active');
      annee = b.dataset.annee;
      filtres();
    };
  });

  filtres();

  var prev = document.getElementById('projetsPrev'), next = document.getElementById('projetsNext');
  if (prev) prev.onclick = function () { idx--; carousel(); };
  if (next) next.onclick = function () { idx++; carousel(); };
  if (track) window.addEventListener('resize', carousel);

  var sections = document.querySelectorAll('section[id]');
  var navAs = document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll', function () {
    var y = window.scrollY + 100;
    sections.forEach(function (s) {
      if (y >= s.offsetTop && y < s.offsetTop + s.offsetHeight) {
        navAs.forEach(function (a) { a.classList.toggle('active', a.href.includes('#' + s.id)); });
      }
    });
  }, { passive: true });

  document.querySelectorAll('.skill-bar-fill').forEach(function (bar) {
    new IntersectionObserver(function (e, obs) {
      if (e[0].isIntersecting) { bar.style.width = bar.dataset.level + '%'; obs.disconnect(); }
    }, { threshold: 0.3 }).observe(bar);
  });
})();
