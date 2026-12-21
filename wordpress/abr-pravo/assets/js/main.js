/* скрипты лендинга, без зависимостей */
(function () {
  'use strict';

  var root = document.documentElement;
  root.classList.add('js');

  /* --- настройки --- */
  // данные из php (wp_localize_script)
  var ASSETS = (window.abrData && window.abrData.assetsUrl) || 'assets/';
  // todo: отправка через ajax
  var FORM_ENDPOINT = '';
  // ключ SmartCaptcha (клиент), пусто — капча выкл.
  var CAPTCHA_SITEKEY = 'ysc1_jbThcGzGaxXmqM0parwmofAhVMeJXbqza54qgxLd0fb73df0';
  var PHONE_TEXT = '+7 950 339-43-39';
  var PHONE_HREF = 'tel:+79503394339';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
  var NB = ' ';

  function store(key, value) {
    try {
      if (value === undefined) return window.localStorage.getItem(key);
      window.localStorage.setItem(key, value);
    } catch (e) { return null; }
  }

  /* --- данные --- */
  var SERVICES = {
    consult: {
      icon: 'chat', title: 'Консультации',
      lead: 'Разбираем вашу ситуацию, изучаем документы и честно оцениваем перспективы. После консультации вы понимаете, какие есть варианты и что делать дальше.',
      includes: ['Устная консультация по вашему вопросу', 'Письменное заключение с выводами и рекомендациями', 'Оценка перспектив и рисков без лишних обещаний'],
      prices: [['Консультация', 'от 500 ₽', 'от 1 000 ₽'], ['Письменная консультация', 'от 1 500 ₽', 'от 2 000 ₽']]
    },
    contracts: {
      icon: 'doc', title: 'Договоры',
      lead: 'Составляем договоры под вашу задачу и проверяем чужие до подписания: находим невыгодные условия и риски, предлагаем правки.',
      includes: ['Анализ договора и список рисков', 'Составление договора под вашу задачу', 'Правки и формулировки, которые защищают ваши интересы'],
      prices: [['Составление, анализ договоров', 'от 3 000 ₽', 'от 4 000 ₽']]
    },
    pretrial: {
      icon: 'mail', title: 'Досудебное урегулирование',
      lead: 'Многие споры можно решить без суда. Готовим претензии, жалобы и другие документы, которые помогают договориться или фиксируют вашу позицию на будущее.',
      includes: ['Претензии контрагентам', 'Жалобы в организации и госорганы', 'Ответы на претензии другой стороны'],
      prices: [['Документы на стадии досудебного урегулирования спора (претензии, жалобы и т. д.)', 'от 3 000 ₽', 'от 5 000 ₽']]
    },
    claims: {
      icon: 'pen', title: 'Иски и возражения',
      lead: 'Готовим исковые заявления, мировые соглашения и возражения на иски. Учитываем судебную практику и реальные риски исполнения решения.',
      includes: ['Исковое заявление', 'Мировое соглашение', 'Возражение на исковое заявление', 'Иски по сложным вопросам с глубокой проработкой'],
      prices: [
        ['Исковое заявление, мировое соглашение', 'от 3 000 ₽', 'от 8 000 ₽'],
        ['Исковое заявление по сложным вопросам', 'от 5 000 ₽', 'от 10 000 ₽'],
        ['Возражение на исковое заявление (без изучения материалов дела)', 'от 3 000 ₽', 'от 8 000 ₽']
      ]
    },
    court: {
      icon: 'court', title: 'Ведение дела в суде',
      lead: 'Полностью сопровождаем гражданское дело в суде первой инстанции: от выработки позиции до решения. Берём на себя сбор доказательств, переписку и подачу документов.',
      includes: ['Выработка правовой позиции', 'Сбор доказательств и подготовка документов', 'Участие в судебных заседаниях', 'Короткие отчёты после каждого этапа'],
      prices: [
        ['Гражданское дело в суде первой инстанции (полное сопровождение)', 'от 30 000 ₽', 'от 30 000 ₽'],
        ['Оплата по судодням', 'от 3 000 ₽|за судодень', 'от 5 000 ₽|за судодень']
      ]
    },
    appeal: {
      icon: 'layers', title: 'Обжалование',
      lead: 'Если решение суда вас не устраивает, готовим жалобы и представляем ваши интересы в апелляционной, кассационной и надзорной инстанциях.',
      includes: ['Анализ решения и перспектив обжалования', 'Апелляционные, кассационные и надзорные жалобы', 'Представительство в вышестоящих судах'],
      prices: [
        ['Апелляционные, кассационные, надзорные жалобы без представительства в суде', 'от 5 000 ₽', 'от 15 000 ₽'],
        ['Гражданское дело в апелляционной, кассационной, надзорной инстанции', 'от 5 000 ₽', 'от 30 000 ₽']
      ]
    },
    admin: {
      icon: 'shield', title: 'Административные дела',
      lead: 'Защищаем по делам об административных правонарушениях: разбираемся в обстоятельствах, готовим позицию и представляем ваши интересы.',
      includes: ['Анализ протокола и материалов дела', 'Подготовка объяснений и ходатайств', 'Представительство в суде и госорганах'],
      prices: [['Дело об административном правонарушении', 'от 5 000 ₽', 'от 15 000 ₽']]
    },
    enforce: {
      icon: 'coins', title: 'Исполнительное производство',
      lead: 'Решение суда важно не только получить, но и исполнить. Сопровождаем исполнительное производство и взаимодействуем с приставами.',
      includes: ['Получение и предъявление исполнительного листа', 'Взаимодействие с судебными приставами', 'Контроль хода исполнения'],
      prices: [['Исполнительное производство', 'от 5%', '5%']]
    }
  };

  /* --- данные --- */
  var LETTERS = {
    ssp: {
      company: 'ООО «СибСтройПроект»', meta: 'Омск · дело № А46-21766/2023, Арбитражный суд Омской области',
      tag: 'Отказ в иске в полном объёме', img: 'sibstroyproekt', pdf: 'letter-sibstroyproekt.pdf',
      quotes: [
        'ООО «СибСтройПроект» был привлечен по делу в качестве Ответчика. Сумма иска для Омска одиозна. Многомиллионна. Дело архисложное. Процесс в Арбитражном суде был длительный, многоэтапный и завершился отказом в исковых требованиях в полном объеме.',
        'Именно Ваша профессиональная компетенция, опыт, смелость, готовность к изучению специфических вопросов в сфере строительства, ответственность, а также конструктивность, последовательность и безошибочность Ваших действий в ходе процесса сделали наше сотрудничество успешным и дело выигрышным!'
      ],
      sign: 'Директор ООО «СибСтройПроект» В. Ю. Шумов'
    },
    agidel: {
      company: 'ООО «Агидель»', meta: 'Екатеринбург · взыскание задолженности по договору строительного подряда',
      tag: '100% требований удовлетворено', img: 'agidel', pdf: 'letter-agidel.pdf',
      quotes: [
        'Специалистами компании были своевременно выявлены риски, подготовлены мотивированные возражения и собраны доказательства, позволившие добиться 100% результата в удовлетворении исковых требований нашей компании.',
        'Благодарим за прозрачность взаимодействия, понятные разъяснения правовых последствий и соблюдение сроков. Такой подход позволил нам принимать управленческие решения на основе объективной оценки рисков.',
        'В условиях противоречивой судебной практики и активной позиции оппонентов она сумела сохранить последовательность правовой позиции, подобрать релевантную судебную практику и убедительно донести нашу позицию до суда.'
      ],
      sign: 'Директор ООО «Агидель» А. А. Швалёв'
    },
    kvantor: {
      company: 'ООО «Квантор-Строй»', meta: 'Екатеринбург · 6 октября 2026',
      tag: 'Иск удовлетворён полностью', img: 'kvantor-stroy', pdf: 'letter-kvantor-stroy.pdf',
      quotes: [
        'В отличие от других предложений, с которыми мы сталкивались, ваша команда не ограничивалась «шаблонными» рекомендациями, а предложила стратегию с учётом судебной практики и реальных рисков исполнения решения.',
        'Результат – решение суда, которым были удовлетворены наши требования в полном объеме – подтверждает, что выбор в пользу вашей компании был обоснован.',
        'Отдельно отмечаем её умение доступно объяснять сложные правовые вопросы, держать нас в курсе всех этапов процесса и оперативно отвечать на возникающие вопросы.'
      ],
      sign: 'Генеральный директор ООО «Квантор-Строй» В. В. Кытов'
    },
    re: {
      company: 'ООО «Региональная экспертиза»', meta: 'Омск · 10 сентября 2025',
      tag: '5 лет сотрудничества', img: 'regionalnaya-ekspertiza', pdf: 'letter-regionalnaya-ekspertiza.pdf',
      quotes: [
        'От лица ООО «РЭ» хотим выразить искреннюю благодарность за профессиональное и качественное юридическое сопровождение, которое вы оказываете нам на протяжении 5 (пяти) лет сотрудничества.',
        'Благодарим её за умение грамотно выстраивать правовую позицию, последовательно отстаивать наши доводы и добиваться справедливых решений даже в сложных и неоднозначных делах.'
      ],
      sign: 'Директор ООО «Региональная экспертиза» Р. А. Фазуллин'
    }
  };

  /* --- helpers --- */
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  // неразрывные пробелы в цене, после | — мелкая подпись
  function priceHTML(raw) {
    var parts = raw.split('|');
    var main = esc(parts[0]).replace(/ /g, NB);
    return main + (parts[1] ? ' <small>' + esc(parts[1]).replace(/ /g, NB) + '</small>' : '');
  }
  function icon(name, cls) {
    return '<svg class="icon' + (cls ? ' ' + cls : '') + '" aria-hidden="true"><use href="#i-' + name + '"/></svg>';
  }
  var toastTimer;
  function toast(text) {
    var t = $('#toast');
    if (!t) return;
    t.textContent = text;
    t.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { t.classList.remove('is-visible'); }, 2400);
  }

  /* --- аудитория --- */
  var audience = store('abr-aud') === 'yur' ? 'yur' : 'fiz';
  function setAudience(aud, animate) {
    audience = aud === 'yur' ? 'yur' : 'fiz';
    root.setAttribute('data-aud', audience);
    $$('[data-aud-btn]').forEach(function (b) {
      b.setAttribute('aria-pressed', b.getAttribute('data-aud-btn') === audience ? 'true' : 'false');
    });
    // подставить выбор в форму
    $$('[data-client="' + audience + '"]').forEach(function (r) {
      var form = r.form;
      if (form && !form.dataset.touchedClient) r.checked = true;
    });
    if (animate && !reduceMotion) {
      $$('[data-prices], .services').forEach(function (el) {
        el.classList.remove('is-swapping');
        void el.offsetWidth;
        el.classList.add('is-swapping');
      });
      setTimeout(function () {
        $$('.is-swapping').forEach(function (el) { el.classList.remove('is-swapping'); });
      }, 600);
    }
    store('abr-aud', audience);
  }
  $$('[data-aud-btn]').forEach(function (b) {
    b.addEventListener('click', function () {
      var next = b.getAttribute('data-aud-btn');
      if (next !== audience) setAudience(next, true);
    });
  });
  $$('input[name="client"]').forEach(function (r) {
    r.addEventListener('change', function () { if (r.form) r.form.dataset.touchedClient = '1'; });
  });
  setAudience(audience, false);

  /* --- вступительная анимация --- */
  function ready() { root.classList.add('is-ready'); }
  if (reduceMotion) {
    ready();
  } else {
    var started = false;
    var go = function () { if (!started) { started = true; requestAnimationFrame(function () { requestAnimationFrame(ready); }); } };
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(go);
    setTimeout(go, 600);
  }

  /* --- появление блоков при прокрутке --- */
  var revealEls = $$('[data-reveal]');
  function settle(el) {
    // убрать атрибуты, иначе ломают hover
    var delay = parseInt(getComputedStyle(el).getPropertyValue('--d'), 10) || 0;
    setTimeout(function () {
      el.removeAttribute('data-reveal');
      el.classList.remove('is-in');
    }, 1300 + delay);
  }
  if ('IntersectionObserver' in window && !reduceMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        e.target.classList.add('is-in');
        io.unobserve(e.target);
        runCounters(e.target);
        settle(e.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-in'); el.removeAttribute('data-reveal'); });
  }

  /* --- счётчики --- */
  function runCounters(scope) {
    $$('[data-count]', scope).forEach(function (el) {
      var target = parseInt(el.getAttribute('data-count'), 10);
      if (!target || reduceMotion) return;
      var dur = 1300, t0 = null;
      el.textContent = '0';
      var step = function (ts) {
        if (!t0) t0 = ts;
        var p = Math.min(1, (ts - t0) / dur);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = String(Math.round(target * eased));
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  }

  /* --- шапка --- */
  var header = $('#header');
  var mbar = $('#mbar');
  var hero = $('.hero');
  var contacts = $('#contacts');
  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (mbar && hero) {
      var pastHero = y > hero.offsetTop + hero.offsetHeight - 200;
      var cRect = contacts ? contacts.getBoundingClientRect() : null;
      var atContacts = cRect ? cRect.top < window.innerHeight * 0.75 : false;
      mbar.classList.toggle('is-visible', pastHero && !atContacts);
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  onScroll();

  /* --- параллакс фото-полосы --- */
  var parallax = $$('[data-parallax]');
  if (parallax.length && !reduceMotion) {
    var ticking = false;
    var applyParallax = function () {
      ticking = false;
      var vh = window.innerHeight;
      parallax.forEach(function (img) {
        var r = img.parentElement.getBoundingClientRect();
        if (r.bottom < -100 || r.top > vh + 100) return;
        // -1…1: смещение от центра экрана
        var progress = (r.top + r.height / 2 - vh / 2) / (vh / 2 + r.height / 2);
        img.style.transform = 'translate3d(0,' + (progress * -6).toFixed(2) + '%,0)';
      });
    };
    var requestParallax = function () {
      if (!ticking) { ticking = true; requestAnimationFrame(applyParallax); }
    };
    window.addEventListener('scroll', requestParallax, { passive: true });
    window.addEventListener('resize', requestParallax);
    applyParallax();
  }

  /* --- активный пункт меню --- */
  var navLinks = $$('.nav a');
  if ('IntersectionObserver' in window && navLinks.length) {
    var map = {};
    navLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        var a = map[e.target.id];
        if (!a) return;
        if (e.isIntersecting) {
          navLinks.forEach(function (l) { l.classList.remove('is-active'); });
          a.classList.add('is-active');
        }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(map).forEach(function (id) { var s = document.getElementById(id); if (s) spy.observe(s); });
  }

  /* --- модальные окна --- */
  function lock() { root.classList.add('is-locked'); }
  function unlockIfNone() { if (!$('dialog[open]')) root.classList.remove('is-locked'); }

  function openModal(id) {
    var d = document.getElementById('modal-' + id);
    if (!d || typeof d.showModal !== 'function') return null;
    if (d.open) return d;
    d.classList.remove('is-closing');
    d.showModal();
    lock();
    var body = $('.modal__body', d);
    if (body) body.scrollTop = 0;
    return d;
  }
  function closeModal(d, instant) {
    if (!d || !d.open || d.classList.contains('is-closing')) return;
    var finish = function () {
      d.classList.remove('is-closing');
      if (d.open) d.close();
    };
    if (instant || reduceMotion) { finish(); return; }
    d.classList.add('is-closing');
    var done = false;
    var onEnd = function (e) {
      if (e && e.target !== d) return;
      if (done) return;
      done = true;
      d.removeEventListener('animationend', onEnd);
      finish();
    };
    d.addEventListener('animationend', onEnd);
    setTimeout(onEnd, 380);
  }
  $$('dialog').forEach(function (d) {
    d.addEventListener('cancel', function (e) { e.preventDefault(); closeModal(d); });
    // фокус вернёт браузер
    d.addEventListener('close', unlockIfNone);
    // клик по фону
    d.addEventListener('mousedown', function (e) { d._downOnSelf = e.target === d; });
    d.addEventListener('click', function (e) {
      if (e.target === d && d._downOnSelf) closeModal(d);
    });
  });

  // цели метрики: form_sent, form_open, phone_click, video_open, max_click
  var METRIKA_ID = 114339595;
  function goal(name) {
    try { if (typeof window.ym === 'function') window.ym(METRIKA_ID, 'reachGoal', name); } catch (err) {}
  }
  document.addEventListener('click', function (e) {
    if (e.target.closest('a[href^="tel:"]')) goal('phone_click');
    var marked = e.target.closest('[data-goal]'); // напр. data-goal="max_click"
    if (marked) goal(marked.getAttribute('data-goal'));
  }, true);

  document.addEventListener('click', function (e) {
    var closer = e.target.closest('[data-close]');
    if (closer) {
      closeModal(closer.closest('dialog'));
      return;
    }
    var opener = e.target.closest('[data-open]');
    if (!opener) return;
    if (opener.getAttribute('data-open') === 'form') goal('form_open');
    if (opener.getAttribute('data-open') === 'video') goal('video_open');
    e.preventDefault();
    var id = opener.getAttribute('data-open');
    var parent = opener.closest('dialog');
    if (parent && !opener.hasAttribute('data-stack')) closeModal(parent, id === 'form' || parent.id === 'modal-menu');

    if (id === 'service') fillService(opener.getAttribute('data-service'));
    if (id === 'letter') fillLetter(opener.getAttribute('data-letter'));
    if (id === 'form') prepareForm(opener.getAttribute('data-topic') || '');
    openModal(id);
    // play() в клике, иначе не будет звука
    if (id === 'video') startVideo();
  });

  // моб. меню: закрыть и прокрутить
  $$('[data-menu-link]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var href = a.getAttribute('href');
      var target = href && href.length > 1 ? document.getElementById(href.slice(1)) : null;
      e.preventDefault();
      closeModal($('#modal-menu'), true);
      root.classList.remove('is-locked');
      requestAnimationFrame(function () {
        if (target) target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        if (history.replaceState) history.replaceState(null, '', href);
      });
    });
  });

  /* --- уведомление о cookie --- */
  // показ через секунду, выбор в localStorage
  var cookieBar = $('#cookie');
  if (cookieBar && store('abr-cookie') !== '1') {
    setTimeout(function () {
      cookieBar.hidden = false;
      requestAnimationFrame(function () {
        requestAnimationFrame(function () { cookieBar.classList.add('is-visible'); });
      });
    }, 1200);
    $('[data-cookie-ok]', cookieBar).addEventListener('click', function () {
      store('abr-cookie', '1');
      cookieBar.classList.remove('is-visible');
      setTimeout(function () { cookieBar.hidden = true; }, reduceMotion ? 0 : 450);
    });
  }

  /* --- видео «О нас за 47 секунд» --- */
  // wide — десктоп, tall — телефон; HLS 480/720/1080
  // hls.js грузим по наведению, запасной вариант — mp4
  var VIDEO = {
    wide: { hls: ASSETS + 'video/wide/master.m3u8', mp4: ASSETS + 'video/wide/720p.mp4', poster: ASSETS + 'video/wide/poster.webp' },
    tall: { hls: ASSETS + 'video/tall/master.m3u8', mp4: ASSETS + 'video/tall/720p.mp4', poster: ASSETS + 'video/tall/poster.webp' }
  };
  var HLS_JS = ASSETS + 'js/vendor/hls.light.min.js';
  var vModal = $('#modal-video');
  var vEl = vModal ? $('video', vModal) : null;
  var vEnd = vModal ? $('.vmodal__end', vModal) : null;
  var hls = null, hlsLoading = null;

  function canNativeHls() { return !!(vEl && vEl.canPlayType('application/vnd.apple.mpegurl')); }
  function canMse() { return !!(window.MediaSource || window.ManagedMediaSource); }
  function loadHlsJs() {
    if (window.Hls) return Promise.resolve(window.Hls);
    if (!hlsLoading) {
      hlsLoading = new Promise(function (resolve, reject) {
        var s = document.createElement('script');
        s.src = HLS_JS;
        s.async = true;
        s.onload = function () { if (window.Hls) resolve(window.Hls); else reject(new Error('hls.js')); };
        s.onerror = function () { hlsLoading = null; reject(new Error('hls.js')); };
        document.head.appendChild(s);
      });
    }
    return hlsLoading;
  }
  // стартовое качество: 0 — 480p, 1 — 720p, 2 — 1080p
  function startLevel() {
    var c = navigator.connection;
    if (!c) return 1;
    if (c.saveData || /2g/.test(c.effectiveType || '')) return 0;
    if (c.downlink >= 5) return 2;
    if (c.downlink && c.downlink < 1.5) return 0;
    return 1;
  }
  function videoFormat() {
    return window.matchMedia('(orientation: portrait)').matches ? 'tall' : 'wide';
  }
  function playVideo() {
    var p = vEl.play();
    // автозапуск запрещён — остаются кнопки плеера
    if (p && p.catch) p.catch(function () {});
  }
  function dropHls() {
    if (hls) { hls.destroy(); hls = null; }
  }
  function useMp4(fmt) {
    dropHls();
    vEl.setAttribute('data-src', 'mp4');
    vEl.src = VIDEO[fmt].mp4;
    if (vModal.open) playVideo();
  }
  function setupVideo(fmt) {
    var src = VIDEO[fmt];
    dropHls();
    vEl.setAttribute('data-fmt', fmt);
    vEl.poster = src.poster;
    if (canNativeHls()) {
      vEl.setAttribute('data-src', 'hls');
      vEl.src = src.hls;
      playVideo();
    } else if (canMse()) {
      vEl.setAttribute('data-src', 'hlsjs');
      vEl.removeAttribute('src');
      loadHlsJs().then(function (Hls) {
        if (vEl.getAttribute('data-fmt') !== fmt) return;
        if (!Hls.isSupported()) { useMp4(fmt); return; }
        hls = new Hls({ startLevel: startLevel(), maxBufferLength: 20 });
        hls.on(Hls.Events.ERROR, function (e, data) { if (data.fatal) useMp4(fmt); });
        hls.on(Hls.Events.MANIFEST_PARSED, function () { if (vModal.open) playVideo(); });
        hls.loadSource(src.hls);
        hls.attachMedia(vEl);
      }, function () { useMp4(fmt); });
    } else {
      useMp4(fmt);
    }
  }
  function startVideo() {
    if (!vEl) return;
    var fmt = videoFormat();
    vModal.setAttribute('data-fmt', fmt);
    vEnd.hidden = true;
    if (vEl.getAttribute('data-fmt') !== fmt) { setupVideo(fmt); return; }
    if (hls) hls.startLoad();
    if (vEl.ended) vEl.currentTime = 0;
    playVideo();
  }
  if (vEl) {
    vEl.addEventListener('error', function () {
      // HLS не открылся — mp4
      if (vEl.getAttribute('data-src') === 'hls') useMp4(vEl.getAttribute('data-fmt'));
    });
    vEl.addEventListener('ended', function () { vEnd.hidden = false; });
    vEl.addEventListener('play', function () { vEnd.hidden = true; });
    vModal.addEventListener('close', function () {
      vEl.pause();
      if (hls) hls.stopLoad();
    });
    $$('[data-video-replay]', vModal).forEach(function (b) {
      b.addEventListener('click', function () { vEl.currentTime = 0; playVideo(); });
    });
    // hls.js заранее, по наведению
    var warmUp = function () { if (!canNativeHls() && canMse()) loadHlsJs().catch(function () {}); };
    $$('[data-open="video"]').forEach(function (b) {
      ['pointerenter', 'focus', 'touchstart'].forEach(function (ev) {
        b.addEventListener(ev, warmUp, { once: true, passive: true });
      });
    });
  }

  /* --- окно услуги --- */
  function fillService(key) {
    var s = SERVICES[key];
    if (!s) return;
    var d = $('#modal-service');
    $('[data-ms-icon]', d).innerHTML = icon(s.icon);
    $('[data-ms-title]', d).textContent = s.title;
    $('[data-ms-lead]', d).textContent = s.lead;
    $('[data-ms-list]', d).innerHTML = s.includes.map(function (t) {
      return '<li>' + icon('check') + '<span>' + esc(t) + '</span></li>';
    }).join('');
    var fizCur = audience === 'fiz' ? ' is-current' : '';
    var yurCur = audience === 'yur' ? ' is-current' : '';
    $('[data-ms-prices]', d).innerHTML =
      '<div class="smodal__prow smodal__prow_head"><span>Услуга</span><span>Физлицам</span><span>Бизнесу</span></div>' +
      s.prices.map(function (p) {
        return '<div class="smodal__prow"><span>' + esc(p[0]) + '</span>' +
          '<span class="price p-col' + fizCur + '">' + priceHTML(p[1]) + '</span>' +
          '<span class="price p-col' + yurCur + '">' + priceHTML(p[2]) + '</span></div>';
      }).join('');
    $('[data-ms-cta]', d).setAttribute('data-topic', s.title);
  }

  /* --- окно письма --- */
  function fillLetter(key) {
    var l = LETTERS[key];
    if (!l) return;
    var d = $('#modal-letter');
    $('[data-ml-tag]', d).textContent = l.tag;
    $('[data-ml-title]', d).textContent = l.company;
    $('[data-ml-meta]', d).textContent = l.meta;
    $('[data-ml-quotes]', d).innerHTML = l.quotes.map(function (q) { return '<p>«' + esc(q) + '»</p>'; }).join('');
    $('[data-ml-sign]', d).textContent = l.sign;
    $('[data-ml-pdf]', d).setAttribute('href', ASSETS + 'docs/' + l.pdf);
    var img = $('[data-ml-img]', d);
    img.src = ASSETS + 'img/letters/' + l.img + '.jpg';
    img.alt = 'Скан благодарственного письма ' + l.company;
  }

  /* --- FAQ --- */
  $$('.qa__q').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var qa = btn.closest('.qa');
      var open = !qa.classList.contains('is-open');
      qa.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  /* --- реквизиты --- */
  $$('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var src = $(btn.getAttribute('data-copy'));
      if (!src) return;
      var text = $$('div', src).map(function (row) {
        var dt = $('dt', row), dd = $('dd', row);
        return dt.textContent.trim() + ': ' + dd.innerText.replace(/\n+/g, '; ').trim();
      }).join('\n');
      var label = $('[data-copy-label]', btn);
      var ok = function () {
        if (label) {
          label.textContent = 'Скопировано';
          setTimeout(function () { label.textContent = 'Скопировать реквизиты'; }, 2000);
        }
        toast('Реквизиты скопированы');
      };
      var fallback = function () {
        var ta = document.createElement('textarea');
        ta.value = text; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
        btn.closest('dialog').appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); ok(); } catch (err) { toast('Не удалось скопировать'); }
        ta.remove();
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(ok, fallback);
      } else {
        fallback();
      }
    });
  });

  /* --- формы --- */
  function formatPhone(value) {
    var digits = value.replace(/\D/g, '');
    if (!digits) return '';
    var d;
    if (/^\s*\+/.test(value)) d = digits.slice(1);                       // +7 …: без кода страны
    else if (digits[0] === '8' || digits[0] === '7') d = digits.slice(1); // 8 913 … или 7 913 …
    else d = digits;
    if (d.length > 10 && (d[0] === '8' || d[0] === '7')) d = d.slice(1);
    if (d === '8') d = '';  // 8 после +7 — префикс, не код
    d = d.slice(0, 10);
    if (!d) return '+7 (';
    var out = '+7';
    if (d.length) out += ' (' + d.slice(0, 3);
    if (d.length >= 3) out += ')';
    if (d.length > 3) out += ' ' + d.slice(3, 6);
    if (d.length > 6) out += '-' + d.slice(6, 8);
    if (d.length > 8) out += '-' + d.slice(8, 10);
    return out;
  }
  $$('[data-phone]').forEach(function (input) {
    input.addEventListener('input', function () {
      var atEnd = input.selectionStart === input.value.length;
      input.value = formatPhone(input.value);
      if (atEnd) input.setSelectionRange(input.value.length, input.value.length);
    });
    input.addEventListener('focus', function () { if (!input.value) input.value = '+7 ('; });
    input.addEventListener('blur', function () { if (input.value.replace(/\D/g, '').length <= 1) input.value = ''; });
  });

  function prepareForm(topic) {
    var d = $('#modal-form');
    var form = $('form', d);
    var success = $('.success', d);
    if (form.hidden) { form.hidden = false; success.hidden = true; }
    form.elements.topic.value = topic;
    var label = $('[data-topic-label]', d);
    if (topic) { label.textContent = 'Тема: ' + topic; label.hidden = false; }
    else { label.hidden = true; }
  }

  function setFieldError(field, on) {
    var wrap = field.closest('.field') || field.closest('.check');
    if (!wrap) return;
    wrap.classList.toggle('is-invalid', on);
    var err = $('.field__err', wrap);
    if (err) err.hidden = !on;
    field.setAttribute('aria-invalid', on ? 'true' : 'false');
  }

  function validate(form) {
    var ok = true, first = null;
    var name = form.elements.name, phone = form.elements.phone, consent = form.elements.consent;
    var nameBad = !name.value.trim();
    setFieldError(name, nameBad);
    if (nameBad) { ok = false; first = first || name; }
    var phoneBad = phone.value.replace(/\D/g, '').length !== 11;
    setFieldError(phone, phoneBad);
    if (phoneBad) { ok = false; first = first || phone; }
    var consentBad = !consent.checked;
    setFieldError(consent, consentBad);
    if (consentBad) { ok = false; first = first || consent; }
    if (first) first.focus();
    return ok;
  }

  /* --- yandex SmartCaptcha --- */
  // запуск при отправке формы
  // окно капчи переносим в отдельный dialog, иначе оно под модалкой
  var captcha = (function () {
    var loading = null, widgetId = null, layer = null, pending = null;

    function settle(ok, value) {
      var p = pending;
      pending = null;
      if (layer && layer.open) layer.close();
      if (!p) return;
      clearTimeout(p.timer);
      if (ok) p.resolve(value); else p.reject(value);
    }

    function adopt(node) {
      if (node && node.nodeType === 1 && node.classList.contains('SmartCaptcha-Overlay') && node.parentNode !== layer) layer.appendChild(node);
    }

    function setup() {
      var sc = window.smartCaptcha;
      layer = document.createElement('dialog');
      layer.className = 'captcha-layer';
      layer.setAttribute('aria-label', 'Проверка: вы не робот');
      document.body.appendChild(layer);
      layer.addEventListener('close', function () {
        if (!pending) return;
        settle(false, 'cancel');
        try { sc.reset(widgetId); } catch (e) {}
      });
      new MutationObserver(function (list) {
        list.forEach(function (m) { Array.prototype.forEach.call(m.addedNodes, adopt); });
      }).observe(document.body, { childList: true });

      var box = document.createElement('div');
      document.body.appendChild(box);
      widgetId = sc.render(box, {
        sitekey: CAPTCHA_SITEKEY, invisible: true, hideShield: true, hl: 'ru',
        callback: function (token) { settle(true, token); }
      });
      $$('.SmartCaptcha-Overlay').forEach(adopt);

      sc.subscribe(widgetId, 'challenge-visible', function () { if (!layer.open) layer.showModal(); });
      sc.subscribe(widgetId, 'challenge-hidden', function () {
        // закрыли без ответа — отмена
        setTimeout(function () { if (pending) settle(false, 'cancel'); else if (layer.open) layer.close(); }, 800);
      });
      sc.subscribe(widgetId, 'network-error', function () { settle(false, 'network'); });
      sc.subscribe(widgetId, 'javascript-error', function () { settle(false, 'js'); });
    }

    function load() {
      if (loading) return loading;
      loading = new Promise(function (resolve, reject) {
        var timer = setTimeout(function () { reject('timeout'); }, 10000);
        window.__abrCaptchaReady = function () {
          clearTimeout(timer);
          try { setup(); resolve(); } catch (e) { reject(e); }
        };
        var s = document.createElement('script');
        s.src = 'https://smartcaptcha.cloud.yandex.ru/captcha.js?render=onload&onload=__abrCaptchaReady';
        s.async = true;
        s.onerror = function () { clearTimeout(timer); reject('load'); };
        document.head.appendChild(s);
      });
      loading.catch(function () { loading = null; });
      return loading;
    }

    return {
      enabled: !!CAPTCHA_SITEKEY && location.protocol !== 'file:',
      warmUp: function () { load().catch(function () {}); },
      // промис с токеном, reject('cancel') — закрыли задание
      token: function () {
        return load().then(function () {
          return new Promise(function (resolve, reject) {
            pending = {
              resolve: resolve, reject: reject,
              timer: setTimeout(function () { if (!layer.open) settle(false, 'timeout'); }, 20000)
            };
            try { window.smartCaptcha.execute(widgetId); } catch (e) { settle(false, e); }
          });
        });
      },
      reset: function () { try { window.smartCaptcha.reset(widgetId); } catch (e) {} }
    };
  })();

  $$('[data-form]').forEach(function (form) {
    var wrap = form.closest('.form-wrap');
    var success = $('.success', wrap);
    var errorBox = $('.form__error', form);
    var submit = $('button[type="submit"]', form);

    if (captcha.enabled) {
      form.addEventListener('focusin', captcha.warmUp, { once: true });
      var note = document.createElement('p');
      note.className = 'form__captcha';
      note.innerHTML = 'Форму защищает Yandex SmartCaptcha: сервис обрабатывает данные о' + NB + 'вашем устройстве, чтобы отличить человека от' + NB + 'робота.';
      submit.insertAdjacentElement('afterend', note);
    }

    ['name', 'phone'].forEach(function (n) {
      form.elements[n].addEventListener('input', function () {
        if (form.elements[n].closest('.field').classList.contains('is-invalid')) setFieldError(form.elements[n], false);
      });
    });
    form.elements.consent.addEventListener('change', function () {
      if (form.elements.consent.checked) setFieldError(form.elements.consent, false);
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      errorBox.hidden = true;
      if (!validate(form)) return;

      var data = new FormData(form);
      submit.classList.add('is-loading');
      submit.disabled = true;

      var done = function () {
        submit.classList.remove('is-loading');
        submit.disabled = false;
        form.reset();
        delete form.dataset.touchedClient;
        setAudience(audience, false);
        form.hidden = true;
        success.hidden = false;
        goal('form_sent');
        var h = $('h4', success);
        if (h) { h.setAttribute('tabindex', '-1'); h.focus(); }
      };
      var fail = function () {
        submit.classList.remove('is-loading');
        submit.disabled = false;
        errorBox.innerHTML = 'Не удалось отправить заявку. Позвоните нам: <a href="' + PHONE_HREF + '">' + PHONE_TEXT.replace(/ /g, NB) + '</a>';
        errorBox.hidden = false;
      };

      // открыто с диска: без сервера
      if (location.protocol === 'file:' || !FORM_ENDPOINT) {
        setTimeout(done, 700);
        return;
      }
      var send = function () {
        fetch(FORM_ENDPOINT, { method: 'POST', body: data, headers: { 'Accept': 'application/json' } })
          .then(function (r) { return r.ok ? r.json() : Promise.reject(r.status); })
          .then(function (res) { if (res && res.ok) done(); else fail(); })
          .catch(fail);
      };
      if (!captcha.enabled) { send(); return; }
      captcha.token().then(function (token) {
        data.append('smart-token', token);
        send();
        captcha.reset(); // токен одноразовый
      }, function (why) {
        if (why === 'cancel') { submit.classList.remove('is-loading'); submit.disabled = false; }
        else fail();
      });
    });
  });

  $$('[data-reset-form]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var wrap = btn.closest('.form-wrap');
      $('form', wrap).hidden = false;
      $('.success', wrap).hidden = true;
    });
  });
})();
