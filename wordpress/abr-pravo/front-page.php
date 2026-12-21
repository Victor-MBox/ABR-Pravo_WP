<?php
/**
 * главная
 */
?>
<!doctype html>
<html <?php language_attributes(); ?> data-aud="fiz">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>АБР Право — юридический центр в Омске</title>
  <meta name="description" content="Юридическая помощь частным лицам и компаниям в Омске: консультации от 500 ₽, договоры, иски, ведение дел в судах всех инстанций. Два офиса: ул. Ленина, 22 и ул. Тарская, 149.">
  <meta name="theme-color" content="#EDEFED">
  <meta name="format-detection" content="telephone=no">

  <meta property="og:type" content="website">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:title" content="АБР Право — юридический центр в Омске">
  <meta property="og:description" content="Вы всегда знаете, на каком этапе ваше дело. Консультации от 500 ₽, суды всех инстанций, два офиса в Омске.">
  <meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
  <meta property="og:image" content="<?php echo abr_asset( 'img/og.png' ); ?>">

  <link rel="icon" href="<?php echo abr_asset( 'img/favicon.ico' ); ?>" sizes="32x32">
  <link rel="icon" href="<?php echo abr_asset( 'img/favicon.svg' ); ?>" type="image/svg+xml">
  <link rel="apple-touch-icon" href="<?php echo abr_asset( 'img/apple-touch-icon.png' ); ?>">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LegalService",
    "name": "АБР Право",
    "alternateName": "Юридический центр «АБР-Права»",
    "url": "<?php echo esc_url( home_url( '/' ) ); ?>",
    "image": "<?php echo abr_asset( 'img/og.png' ); ?>",
    "email": "abrpravo55@mail.ru",
    "description": "Юридическая помощь частным лицам и компаниям: консультации, договоры, досудебное урегулирование, представительство в судах всех инстанций, исполнительное производство.",
    "telephone": "+7-950-339-43-39",
    "priceRange": "от 500 ₽",
    "areaServed": "Омск",
    "address": [
      { "@type": "PostalAddress", "streetAddress": "ул. Ленина, д. 22, офис 207", "addressLocality": "Омск", "addressCountry": "RU" },
      { "@type": "PostalAddress", "streetAddress": "ул. Тарская, д. 149, офис 103", "addressLocality": "Омск", "addressCountry": "RU" }
    ]
  }
  </script>
  <!-- метрика -->
  <script type="text/javascript">
    (function(m,e,t,r,i,k,a){
      m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
      m[i].l=1*new Date();
      for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
      k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=114339595', 'ym');

    ym(114339595, 'init', {ssr:true, webvisor:true, clickmap:true, referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
  </script>
  <noscript><div><img src="https://mc.yandex.ru/watch/114339595" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- пятна света на фоне -->
<div class="ambient" aria-hidden="true"><span></span><span></span><span></span></div>

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="i-arrow-ur" viewBox="0 0 24 24"><path d="M7 17 17 7M8.5 7H17v8.5"/></symbol>
    <symbol id="i-phone" viewBox="0 0 24 24"><path d="M21 16.4v2.9a1.9 1.9 0 0 1-2.1 1.9 18.8 18.8 0 0 1-8.2-2.9 18.5 18.5 0 0 1-5.7-5.7A18.8 18.8 0 0 1 2.1 4.4 1.9 1.9 0 0 1 4 2.3h2.9a1.9 1.9 0 0 1 1.9 1.6c.1.9.4 1.8.7 2.7a1.9 1.9 0 0 1-.4 2L7.8 9.8a15.2 15.2 0 0 0 5.7 5.7l1.2-1.2a1.9 1.9 0 0 1 2-.4c.9.3 1.8.6 2.7.7a1.9 1.9 0 0 1 1.6 1.8Z"/></symbol>
    <symbol id="i-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 8h16M4 16h16"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.1-7-11.4a7 7 0 0 1 14 0C19 14.9 12 21 12 21Z"/><circle cx="12" cy="9.6" r="2.6"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5 9.5 17 19 7.5"/></symbol>
    <symbol id="i-copy" viewBox="0 0 24 24"><rect x="9" y="9" width="11" height="11" rx="2.4"/><path d="M5 15V6.4A2.4 2.4 0 0 1 7.4 4H15"/></symbol>
    <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 3H7.4A2.4 2.4 0 0 0 5 5.4v13.2A2.4 2.4 0 0 0 7.4 21h9.2a2.4 2.4 0 0 0 2.4-2.4V8Z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></symbol>
    <symbol id="i-chat" viewBox="0 0 24 24"><path d="M20.5 11.6a8.1 8.1 0 0 1-11.8 7.2L4 20l1.2-4.4a8.1 8.1 0 1 1 15.3-4Z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/></symbol>
    <symbol id="i-doc" viewBox="0 0 24 24"><path d="M14 3H7.4A2.4 2.4 0 0 0 5 5.4v13.2A2.4 2.4 0 0 0 7.4 21h9.2a2.4 2.4 0 0 0 2.4-2.4V8Z"/><path d="M14 3v5h5M9 12.5h6M9 16.5h6"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2.4"/><path d="m3.5 7.5 8.5 6 8.5-6"/></symbol>
    <symbol id="i-pen" viewBox="0 0 24 24"><path d="M4 20h4L19.2 8.8a2.8 2.8 0 0 0-4-4L4 16Z"/><path d="m13.5 6.5 4 4"/></symbol>
    <symbol id="i-court" viewBox="0 0 24 24"><path d="M3 9.5 12 4l9 5.5M5 10v8M9.7 10v8M14.3 10v8M19 10v8M3 20.5h18"/></symbol>
    <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3.5 8.5 4.3L12 12 3.5 7.8Z"/><path d="m3.5 12 8.5 4.3 8.5-4.3M3.5 16.2 12 20.5l8.5-4.3"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 19.5 6v5.6c0 4.5-3.2 8.3-7.5 9.4-4.3-1.1-7.5-4.9-7.5-9.4V6Z"/><path d="m9 12 2.2 2.2L15.5 10"/></symbol>
    <symbol id="i-coins" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7.5" ry="3"/><path d="M4.5 6v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3V6M4.5 12v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3v-6"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-list" viewBox="0 0 24 24"><path d="M9.5 6.5h10M9.5 12h10M9.5 17.5h10M4.5 6.5h.01M4.5 12h.01M4.5 17.5h.01"/></symbol>
    <symbol id="i-case" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2.4"/><path d="M8.5 7V5.4A2.4 2.4 0 0 1 10.9 3h2.2a2.4 2.4 0 0 1 2.4 2.4V7M3 12.5h18"/></symbol>
    <symbol id="i-scale" viewBox="0 0 24 24"><path d="M12 3.5v17M7 20.5h10M5 7h14M5 7l-2.5 6.5a2.6 2.6 0 0 0 5 0Zm14 0-2.5 6.5a2.6 2.6 0 0 0 5 0Z"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>
    <symbol id="i-play" viewBox="0 0 24 24"><path d="M8 5.2v13.6a1 1 0 0 0 1.5.86l11-6.8a1 1 0 0 0 0-1.72l-11-6.8A1 1 0 0 0 8 5.2Z"/></symbol>
    <symbol id="i-replay" viewBox="0 0 24 24"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3M4.5 4v4h4"/></symbol>
  </defs>
</svg>

<a class="skip-link" href="#main">Перейти к содержанию</a>

<!-- header -->
<header class="header" id="header">
  <div class="container">
    <div class="header__bar">
      <a class="logo" href="#top" aria-label="АБР Право, на главную">
        <span class="logo__mark" aria-hidden="true"></span>
        <span class="logo__text">АБР Право</span>
      </a>
      <nav class="nav" aria-label="Основное меню">
        <a href="#approach">Подход</a>
        <a href="#services">Услуги</a>
        <a href="#prices">Цены</a>
        <a href="#reviews">Отзывы</a>
        <a href="#faq">Вопросы</a>
        <a href="#contacts">Контакты</a>
      </nav>
      <div class="header__actions">
        <a class="header__phone" href="tel:+79503394339">
          <svg class="icon" aria-hidden="true"><use href="#i-phone"/></svg>
          <span class="header__phone-text">+7&nbsp;950&nbsp;339-43-39</span>
        </a>
        <button class="btn btn_primary btn_sm header__cta" type="button" data-open="form">Записаться</button>
        <button class="burger" type="button" data-open="menu" aria-label="Открыть меню">
          <svg class="icon" aria-hidden="true"><use href="#i-menu"/></svg>
        </button>
      </div>
    </div>
  </div>
</header>

<main id="main">

  <!-- hero -->
  <section class="hero bleed" id="top">
    <div class="hero__text">
      <span class="chip" data-hero style="--d:0">Юридический центр в Омске</span>
      <h1 class="hero__title">
        <span class="line"><span style="--i:0">Вы всегда знаете,</span></span>
        <span class="line"><span style="--i:1" class="accent">на каком этапе</span></span>
        <span class="line"><span style="--i:2">ваше дело</span></span>
      </h1>
      <p class="hero__lead" data-hero style="--d:450">Ведём гражданские и арбитражные дела в&nbsp;судах всех инстанций. Фиксируем план действий, регулярно присылаем короткие отчёты и&nbsp;заранее предупреждаем о&nbsp;рисках. Без сложного жаргона.</p>
      <div class="hero__actions" data-hero style="--d:580">
        <button class="btn btn_primary" type="button" data-open="form">
          Записаться на консультацию
          <svg class="icon arrow" aria-hidden="true"><use href="#i-arrow"/></svg>
        </button>
        <button class="btn btn_ghost vbtn" type="button" data-open="video" aria-haspopup="dialog">
          <span class="vbtn__thumb" aria-hidden="true">
            <img src="<?php echo abr_asset( 'video/thumb.webp' ); ?>" width="44" height="44" alt="" decoding="async">
            <span class="vbtn__play"><svg class="icon"><use href="#i-play"/></svg></span>
          </span>
          <span class="vbtn__text">
            <span class="vbtn__title">О&nbsp;нас за&nbsp;47&nbsp;секунд</span>
            <span class="vbtn__meta">Смотреть видео</span>
          </span>
        </button>
      </div>
      <ul class="hero__perks" data-hero style="--d:700">
        <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>Фиксируем план и&nbsp;сроки</li>
        <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>Короткие отчёты по&nbsp;делу</li>
        <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>О&nbsp;рисках говорим заранее</li>
      </ul>
    </div>

    <figure class="hero__media">
      <img src="<?php echo abr_asset( 'img/photos/cta-consult.jpg' ); ?>" alt="Юрист на консультации с&nbsp;клиентом" width="1200" height="1000" fetchpriority="high" decoding="async">
    </figure>

    <aside class="hero__quick" aria-labelledby="hq-title" data-hero style="--d:400">
      <div class="price-head">
        <h2 id="hq-title">Сколько стоит</h2>
        <div class="seg" role="group" aria-label="Показать цены">
          <span class="seg__thumb" aria-hidden="true"></span>
          <button type="button" data-aud-btn="fiz" aria-pressed="true">Физлицам</button>
          <button type="button" data-aud-btn="yur" aria-pressed="false">Бизнесу</button>
        </div>
      </div>
      <ul class="prows" data-prices>
        <li class="prow"><span>Консультация</span><span class="price"><span class="p-fiz">от&nbsp;500&nbsp;₽</span><span class="p-yur">от&nbsp;1&nbsp;000&nbsp;₽</span></span></li>
        <li class="prow"><span>Анализ договора</span><span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;4&nbsp;000&nbsp;₽</span></span></li>
        <li class="prow"><span>Исковое заявление</span><span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;8&nbsp;000&nbsp;₽</span></span></li>
        <li class="prow"><span>Ведение дела в&nbsp;суде</span><span class="price"><span class="p-fiz">от&nbsp;30&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;30&nbsp;000&nbsp;₽</span></span></li>
      </ul>
      <a class="more-link" href="#prices">Весь прайс <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    </aside>
  </section>

  <!-- цифры и клиенты -->
  <section class="trust" aria-labelledby="results-title">
    <div class="container">
      <h2 class="sr-only" id="results-title">Результаты</h2>
      <div class="stats" data-reveal>
        <div class="stat">
          <b><span data-count="5">5</span>&nbsp;лет</b>
          <p>ведём юридическое сопровождение ООО&nbsp;«Региональная экспертиза»</p>
        </div>
        <div class="stat">
          <b><span data-count="100">100</span>%</b>
          <p>исковых требований удовлетворено по делу ООО&nbsp;«Агидель»</p>
        </div>
        <div class="stat">
          <b>Отказ</b>
          <p>в&nbsp;многомиллионном иске к&nbsp;ООО&nbsp;«СибСтройПроект», Арбитражный суд Омской области</p>
        </div>
        <div class="stat">
          <b><span data-count="2">2</span>&nbsp;офиса</b>
          <p>в&nbsp;Омске: на&nbsp;Ленина,&nbsp;22 и&nbsp;на&nbsp;Тарской,&nbsp;149</p>
        </div>
      </div>
      <div class="clients" data-reveal style="--d:120">
        <span class="clients__label">Нам доверяют</span>
        <div class="marquee">
          <div class="marquee__track">
            <span>ООО «Региональная экспертиза»</span>
            <span>ООО «Агидель»</span>
            <span>ООО «Квантор-Строй»</span>
            <span>ООО «СибСтройПроект»</span>
            <span>Частные клиенты Омска</span>
          </div>
          <div class="marquee__track" aria-hidden="true">
            <span>ООО «Региональная экспертиза»</span>
            <span>ООО «Агидель»</span>
            <span>ООО «Квантор-Строй»</span>
            <span>ООО «СибСтройПроект»</span>
            <span>Частные клиенты Омска</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- approach -->
  <section class="section section_white" id="approach" aria-labelledby="approach-title">
    <div class="approach bleed">
      <figure class="approach__media" data-reveal>
        <img src="<?php echo abr_asset( 'img/photos/approach-office.jpg' ); ?>" alt="Кабинет юриста: рабочий стол и&nbsp;лампа" width="1000" height="1333" loading="lazy" decoding="async">
        <figcaption class="photo-chip">Частные лица и&nbsp;компании</figcaption>
      </figure>
      <div class="approach__head" data-reveal style="--d:80">
        <span class="eyebrow eyebrow_num"><b>01</b>Подход</span>
        <h2 class="h2" id="approach-title">Наша сила — в&nbsp;глубокой специализации и&nbsp;умении видеть проблему с&nbsp;разных сторон</h2>
        <p class="lead">Мы не просто решаем юридические вопросы. Мы снимаем с&nbsp;вас тревогу и&nbsp;неопределённость.</p>
      </div>
      <ol class="principles approach__list" data-reveal style="--d:160">
        <li>
          <h3>Понятно на каждом этапе</h3>
          <p>Объясняем без сложного жаргона, с&nbsp;чёткими сроками и&nbsp;понятными статусами. Вы всегда знаете, что происходит с&nbsp;делом и&nbsp;что делать дальше.</p>
        </li>
        <li>
          <h3>Прозрачная работа</h3>
          <p>Фиксируем план действий, регулярно даём короткие отчёты и&nbsp;заранее предупреждаем о&nbsp;рисках. Вы не&nbsp;остаётесь наедине с&nbsp;документами и&nbsp;ожиданиями.</p>
        </li>
        <li>
          <h3>Организацию берём на&nbsp;себя</h3>
          <p>Сбор доказательств, переписка, подача документов, взаимодействие с&nbsp;госорганами. Это экономит ваше время и&nbsp;снижает стресс.</p>
        </li>
        <li>
          <h3>Не обещаем невозможного</h3>
          <p>Если перспективы дела невысоки, честно говорим об этом и&nbsp;предлагаем реалистичные варианты: минимизировать убытки, договориться, зафиксировать позицию.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- services -->
  <section class="section" id="services" aria-labelledby="services-title">
    <div class="container">
      <div class="section-head" data-reveal>
        <div>
          <span class="eyebrow eyebrow_num"><b>02</b>Услуги</span>
          <h2 class="h2" id="services-title">Чем мы помогаем</h2>
        </div>
        <p class="lead">Работаем с&nbsp;частными лицами и&nbsp;компаниями. Нажмите на&nbsp;услугу, чтобы посмотреть, что входит в&nbsp;работу и&nbsp;сколько она стоит.</p>
      </div>

      <div class="services">
        <button class="card service service_wide" type="button" data-open="service" data-service="consult" data-reveal style="--d:0">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-chat"/></svg></span>
          <h3>Консультации</h3>
          <p>Разбираем ситуацию, изучаем документы и&nbsp;честно оцениваем перспективы. После консультации вы понимаете, какие есть варианты и&nbsp;что делать дальше.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;500&nbsp;₽</span><span class="p-yur">от&nbsp;1&nbsp;000&nbsp;₽</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
          <span class="service__photo"><img src="<?php echo abr_asset( 'img/photos/step-1.jpg' ); ?>" alt="" width="900" height="600" loading="lazy" decoding="async"></span>
        </button>
        <button class="card service" type="button" data-open="service" data-service="contracts" data-reveal style="--d:70">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-doc"/></svg></span>
          <h3>Договоры</h3>
          <p>Составляем договоры под вашу задачу и&nbsp;проверяем риски до&nbsp;подписания.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;4&nbsp;000&nbsp;₽</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card service" type="button" data-open="service" data-service="pretrial" data-reveal style="--d:140">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-mail"/></svg></span>
          <h3>Досудебное урегулирование</h3>
          <p>Претензии и&nbsp;жалобы, которые помогают решить спор без суда.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;5&nbsp;000&nbsp;₽</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card service" type="button" data-open="service" data-service="claims" data-reveal style="--d:0">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-pen"/></svg></span>
          <h3>Иски и&nbsp;возражения</h3>
          <p>Исковые заявления, мировые соглашения и&nbsp;возражения на&nbsp;иски.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;8&nbsp;000&nbsp;₽</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card service" type="button" data-open="service" data-service="court" data-reveal style="--d:70">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-court"/></svg></span>
          <h3>Ведение дела в&nbsp;суде</h3>
          <p>Полное сопровождение гражданского дела в&nbsp;первой инстанции.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;30&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;30&nbsp;000&nbsp;₽</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card service" type="button" data-open="service" data-service="appeal" data-reveal style="--d:140">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-layers"/></svg></span>
          <h3>Обжалование</h3>
          <p>Апелляционные, кассационные и&nbsp;надзорные жалобы, представительство.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;15&nbsp;000&nbsp;₽</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card service" type="button" data-open="service" data-service="admin" data-reveal style="--d:210">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg></span>
          <h3>Административные дела</h3>
          <p>Защита по&nbsp;делам об&nbsp;административных правонарушениях.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;15&nbsp;000&nbsp;₽</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card service" type="button" data-open="service" data-service="enforce" data-reveal style="--d:280">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-coins"/></svg></span>
          <h3>Исполнительное производство</h3>
          <p>Добиваемся реального исполнения решения суда.</p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz">от&nbsp;5%</span><span class="p-yur">5%</span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
      </div>
    </div>
  </section>

  <!-- process -->
  <section class="section section_deep section_process" id="process" aria-labelledby="process-title">
    <div class="container">
      <div class="section-head" data-reveal>
        <div>
          <span class="eyebrow eyebrow_num"><b>03</b>Как мы работаем</span>
          <h2 class="h2" id="process-title">Четыре шага от&nbsp;первого звонка до&nbsp;результата</h2>
        </div>
        <p class="lead">На каждом шаге вы знаете, что происходит и&nbsp;что будет дальше.</p>
      </div>
      <ol class="steps">
        <li class="step" data-reveal style="--d:0">
          <span class="step__num" aria-hidden="true">01</span>
          <h3>Консультация</h3>
          <p>Выслушаем, изучим документы и&nbsp;честно оценим перспективы. Если шансы невысоки, скажем об&nbsp;этом сразу.</p>
        </li>
        <li class="step" data-reveal style="--d:120">
          <span class="step__num" aria-hidden="true">02</span>
          <h3>План и&nbsp;стоимость</h3>
          <p>Фиксируем план действий, сроки и&nbsp;стоимость. Вы заранее знаете, что и&nbsp;когда будет происходить.</p>
        </li>
        <li class="step" data-reveal style="--d:240">
          <span class="step__num" aria-hidden="true">03</span>
          <h3>Работа по&nbsp;делу</h3>
          <p>Готовим документы, собираем доказательства, ведём переписку и&nbsp;представляем вас в&nbsp;суде. Присылаем короткие отчёты.</p>
        </li>
        <li class="step" data-reveal style="--d:360">
          <span class="step__num" aria-hidden="true">04</span>
          <h3>Результат</h3>
          <p>Добиваемся решения и&nbsp;помогаем его исполнить. Если спор можно закончить миром, предложим и&nbsp;этот вариант.</p>
        </li>
      </ol>
    </div>
  </section>

  <!-- prices -->
  <section class="section section_white section_prices" id="prices" aria-labelledby="prices-title">
    <div class="container prices">
      <div class="prices__side" data-reveal>
        <span class="eyebrow eyebrow_num"><b>04</b>Цены</span>
        <h2 class="h2" id="prices-title">Стоимость услуг</h2>
        <p class="lead">Цены указаны «от»: итог зависит от&nbsp;сложности дела. Точную стоимость назовём на&nbsp;консультации, до&nbsp;начала работы.</p>
        <div class="seg seg_lg" role="group" aria-label="Показать цены">
          <span class="seg__thumb" aria-hidden="true"></span>
          <button type="button" data-aud-btn="fiz" aria-pressed="true">Физическим лицам</button>
          <button type="button" data-aud-btn="yur" aria-pressed="false">Юридическим лицам</button>
        </div>
        <button class="btn btn_primary prices__cta" type="button" data-open="form">
          Записаться на консультацию
          <svg class="icon arrow" aria-hidden="true"><use href="#i-arrow"/></svg>
        </button>
        <p class="prices__note">
          <svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg>
          <span>Первая консультация — <b><span class="p-fiz">от&nbsp;500&nbsp;₽</span><span class="p-yur">от&nbsp;1&nbsp;000&nbsp;₽</span></b>. На&nbsp;ней разберём документы и&nbsp;назовём точную стоимость дальнейшей работы.</span>
        </p>
      </div>

      <div class="ptable" data-prices data-reveal style="--d:120">
        <div class="pgroup">
          <h3>Консультации</h3>
          <ul>
            <li class="prow"><span>Консультация</span><span class="price"><span class="p-fiz">от&nbsp;500&nbsp;₽</span><span class="p-yur">от&nbsp;1&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Письменная консультация</span><span class="price"><span class="p-fiz">от&nbsp;1&nbsp;500&nbsp;₽</span><span class="p-yur">от&nbsp;2&nbsp;000&nbsp;₽</span></span></li>
          </ul>
        </div>
        <div class="pgroup">
          <h3>Документы</h3>
          <ul>
            <li class="prow"><span>Составление, анализ договоров</span><span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;4&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Документы на&nbsp;стадии досудебного урегулирования спора <small>претензии, жалобы и&nbsp;т.&nbsp;д.</small></span><span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;5&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Исковое заявление, мировое соглашение</span><span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;8&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Исковое заявление по&nbsp;сложным вопросам</span><span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;10&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Возражение на&nbsp;исковое заявление <small>без изучения материалов дела</small></span><span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;8&nbsp;000&nbsp;₽</span></span></li>
          </ul>
        </div>
        <div class="pgroup">
          <h3>Представительство в&nbsp;суде</h3>
          <ul>
            <li class="prow"><span>Гражданское дело в&nbsp;суде первой инстанции <small>полное сопровождение дела</small></span><span class="price"><span class="p-fiz">от&nbsp;30&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;30&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Апелляционные, кассационные, надзорные жалобы <small>без представительства в&nbsp;суде</small></span><span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;15&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Гражданское дело в&nbsp;апелляционной, кассационной, надзорной инстанции</span><span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;30&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Дело об&nbsp;административном правонарушении</span><span class="price"><span class="p-fiz">от&nbsp;5&nbsp;000&nbsp;₽</span><span class="p-yur">от&nbsp;15&nbsp;000&nbsp;₽</span></span></li>
            <li class="prow"><span>Оплата по&nbsp;судодням</span><span class="price"><span class="p-fiz">от&nbsp;3&nbsp;000&nbsp;₽ <small>за&nbsp;судодень</small></span><span class="p-yur">от&nbsp;5&nbsp;000&nbsp;₽ <small>за&nbsp;судодень</small></span></span></li>
          </ul>
        </div>
        <div class="pgroup">
          <h3>Другое</h3>
          <ul>
            <li class="prow"><span>Исполнительное производство</span><span class="price"><span class="p-fiz">от&nbsp;5%</span><span class="p-yur">5%</span></span></li>
            <li class="prow"><span>Иные виды юридических услуг</span><span class="price"><span class="p-fiz">договорная</span><span class="p-yur">договорная</span></span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- lawyer -->
  <!-- вместо фото пока эмблема -->
  <section class="section section_mint" id="lawyer" aria-labelledby="lawyer-title">
    <div class="container lawyer">
      <figure class="portrait" data-reveal>
        <svg viewBox="0 0 240 240" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Эмблема: весы правосудия и надпись «Ваш юрист»" focusable="false">
          <circle class="emblem__line" cx="120" cy="120" r="113" fill="none" stroke-width="1.8"/>
          <circle class="emblem__line emblem__soft" cx="120" cy="120" r="107" fill="none" stroke-width="1"/>
          <circle class="emblem__line" cx="120" cy="120" r="73" fill="none" stroke-width="1.6"/>
          <path id="em3-top" d="M33 120A87 87 0 0 1 207 120" fill="none"/>
          <path id="em3-bot" d="M20 120A100 100 0 0 0 220 120" fill="none"/>
          <text class="emblem__text" font-size="17" letter-spacing="4.6"><textPath href="#em3-top" startOffset="50%" text-anchor="middle">ВАШ ЮРИСТ</textPath></text>
          <text class="emblem__text emblem__text_soft" font-size="12" letter-spacing="4.5"><textPath href="#em3-bot" startOffset="50%" text-anchor="middle">АБР ПРАВО · ОМСК</textPath></text>
          <circle class="emblem__dot" cx="27" cy="120" r="2.6"/><circle class="emblem__dot" cx="213" cy="120" r="2.6"/>
          <g class="emblem__line" transform="translate(66 70) scale(0.9)" stroke-width="2.8" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="60" cy="13" r="4.2"/>
            <path d="M60 17.5V103"/>
            <path d="M16 35Q60 22 104 35"/>
            <circle cx="60" cy="29" r="3.2"/>
            <circle cx="16" cy="35" r="3"/><circle cx="104" cy="35" r="3"/>
            <path d="M16 38L4 76M16 38L28 76M104 38L92 76M104 38L116 76"/>
            <path class="emblem__pan" d="M1 76H31Q29 89 16 89Q3 89 1 76Z"/>
            <path class="emblem__pan" d="M89 76H119Q117 89 104 89Q91 89 89 76Z"/>
            <path d="M42 112Q42 103 51 103H69Q78 103 78 112Z"/>
          </g>
        </svg>
        <figcaption class="portrait__caption">
          <b>Яковлева Елена Валерьевна</b>
          <span>Юрист, руководитель юридического центра «АБР-Права»</span>
        </figcaption>
      </figure>
      <div class="lawyer__text" data-reveal style="--d:100">
        <span class="eyebrow eyebrow_num"><b>05</b>Кто ведёт ваше дело</span>
        <h2 class="h2" id="lawyer-title">Юрист, которого клиенты благодарят лично</h2>
        <p class="lead">Елена Валерьевна представляет интересы клиентов в&nbsp;судах различных инстанций, в&nbsp;том числе в&nbsp;Арбитражном суде Омской области. Ведёт гражданские и&nbsp;арбитражные споры, включая сложные дела в&nbsp;строительной сфере.</p>
        <ul class="facts">
          <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>Суды различных инстанций</li>
          <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>Гражданские и&nbsp;арбитражные споры</li>
          <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>Частные лица и&nbsp;компании</li>
        </ul>
        <ul class="quotes">
          <li>
            <p>«Умение грамотно выстраивать правовую позицию, последовательно отстаивать наши доводы и&nbsp;добиваться справедливых решений даже в&nbsp;сложных и&nbsp;неоднозначных делах».</p>
            <span>ООО «Региональная экспертиза»</span>
          </li>
          <li>
            <p>«Умение доступно объяснять сложные правовые вопросы, держать нас в&nbsp;курсе всех этапов процесса и&nbsp;оперативно отвечать на&nbsp;возникающие вопросы».</p>
            <span>ООО «Квантор-Строй»</span>
          </li>
          <li>
            <p>«Её настойчивость и&nbsp;профессиональная выдержка сыграли важную роль в&nbsp;достижении итогового результата».</p>
            <span>ООО «Агидель»</span>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <!-- reviews -->
  <section class="section section_reviews" id="reviews" aria-labelledby="reviews-title">
    <div class="container">
      <div class="section-head" data-reveal>
        <div>
          <span class="eyebrow eyebrow_num"><b>06</b>Отзывы</span>
          <h2 class="h2" id="reviews-title">Благодарственные письма клиентов</h2>
        </div>
        <p class="lead">Оригиналы с&nbsp;подписями и&nbsp;печатями. Нажмите на&nbsp;письмо, чтобы прочитать его целиком.</p>
      </div>

      <div class="reviews">
        <button class="card review" type="button" data-open="letter" data-letter="ssp" data-reveal style="--d:0">
          <span class="review__scan"><img src="<?php echo abr_asset( 'img/letters/sibstroyproekt-thumb.jpg' ); ?>" alt="Благодарственное письмо ООО «СибСтройПроект»" width="560" height="787" loading="lazy" decoding="async"></span>
          <span class="review__body">
            <span class="tag">Отказ в&nbsp;иске в&nbsp;полном объёме</span>
            <h3>ООО «СибСтройПроект»</h3>
            <span class="review__meta">Омск · Арбитражный суд Омской области</span>
            <span class="review__quote">«Процесс в&nbsp;Арбитражном суде был длительный, многоэтапный и&nbsp;завершился отказом в&nbsp;исковых требованиях в&nbsp;полном объеме».</span>
            <span class="review__more">Читать письмо <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card review" type="button" data-open="letter" data-letter="agidel" data-reveal style="--d:80">
          <span class="review__scan"><img src="<?php echo abr_asset( 'img/letters/agidel-thumb.jpg' ); ?>" alt="Благодарственное письмо ООО «Агидель»" width="560" height="792" loading="lazy" decoding="async"></span>
          <span class="review__body">
            <span class="tag">100% требований удовлетворено</span>
            <h3>ООО «Агидель»</h3>
            <span class="review__meta">Екатеринбург · строительный подряд</span>
            <span class="review__quote">«Благодарим за&nbsp;прозрачность взаимодействия, понятные разъяснения правовых последствий и&nbsp;соблюдение сроков».</span>
            <span class="review__more">Читать письмо <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card review" type="button" data-open="letter" data-letter="kvantor" data-reveal style="--d:160">
          <span class="review__scan"><img src="<?php echo abr_asset( 'img/letters/kvantor-stroy-thumb.jpg' ); ?>" alt="Благодарственное письмо ООО «Квантор-Строй»" width="560" height="792" loading="lazy" decoding="async"></span>
          <span class="review__body">
            <span class="tag">Иск удовлетворён полностью</span>
            <h3>ООО «Квантор-Строй»</h3>
            <span class="review__meta">Екатеринбург · 6&nbsp;октября 2026</span>
            <span class="review__quote">«Ваша команда не ограничивалась „шаблонными“ рекомендациями, а&nbsp;предложила стратегию с&nbsp;учётом судебной практики».</span>
            <span class="review__more">Читать письмо <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
        <button class="card review" type="button" data-open="letter" data-letter="re" data-reveal style="--d:240">
          <span class="review__scan"><img src="<?php echo abr_asset( 'img/letters/regionalnaya-ekspertiza-thumb.jpg' ); ?>" alt="Благодарственное письмо ООО «Региональная экспертиза»" width="560" height="792" loading="lazy" decoding="async"></span>
          <span class="review__body">
            <span class="tag">5 лет сотрудничества</span>
            <h3>ООО «Региональная экспертиза»</h3>
            <span class="review__meta">Омск · 10&nbsp;сентября 2025</span>
            <span class="review__quote">«Ваше внимательное отношение к&nbsp;нашим запросам, оперативность и&nbsp;высокий уровень компетентности сделали сотрудничество плодотворным».</span>
            <span class="review__more">Читать письмо <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
      </div>
    </div>
  </section>

  <!-- faq -->
  <section class="section section_white section_faq" id="faq" aria-labelledby="faq-title">
    <div class="container faq">
      <div class="faq__side" data-reveal>
        <span class="eyebrow eyebrow_num"><b>07</b>Вопросы</span>
        <h2 class="h2" id="faq-title">Частые вопросы</h2>
        <div class="card ask">
          <p>Не нашли ответ? Позвоните, и&nbsp;мы подскажем, с&nbsp;чего начать.</p>
          <a class="ask__phone" href="tel:+79503394339">+7&nbsp;950&nbsp;339-43-39</a>
          <button class="btn btn_primary btn_block" type="button" data-open="form">Записаться на консультацию</button>
        </div>
      </div>
      <div class="faq__list" data-reveal style="--d:100">
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="qa-1" id="qa-1-btn">
            <span>Сколько стоит консультация?</span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="qa-1" role="region" aria-labelledby="qa-1-btn"><div><p>Устная консультация — от&nbsp;500&nbsp;₽ для частных лиц и&nbsp;от&nbsp;1&nbsp;000&nbsp;₽ для компаний. Письменная — от&nbsp;1&nbsp;500&nbsp;₽ и&nbsp;от&nbsp;2&nbsp;000&nbsp;₽. Стоимость дальнейшей работы называем на&nbsp;консультации, до&nbsp;её начала.</p></div></div>
        </div>
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="qa-2" id="qa-2-btn">
            <span>Что взять с&nbsp;собой на&nbsp;консультацию?</span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="qa-2" role="region" aria-labelledby="qa-2-btn"><div><p>Все документы по&nbsp;вопросу: договоры, переписку, претензии, квитанции, решения и&nbsp;определения суда, если они есть. Чем полнее картина, тем точнее оценка.</p></div></div>
        </div>
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="qa-3" id="qa-3-btn">
            <span>Как я буду узнавать, что происходит с&nbsp;делом?</span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="qa-3" role="region" aria-labelledby="qa-3-btn"><div><p>Мы фиксируем план действий и&nbsp;регулярно даём короткие отчёты: что сделано, что дальше и&nbsp;есть ли риски. Без сложного жаргона, с&nbsp;понятными сроками и&nbsp;статусами.</p></div></div>
        </div>
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="qa-4" id="qa-4-btn">
            <span>Что, если шансы выиграть невелики?</span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="qa-4" role="region" aria-labelledby="qa-4-btn"><div><p>Скажем об&nbsp;этом честно. И&nbsp;предложим реалистичные варианты: минимизировать убытки, договориться с&nbsp;другой стороной или зафиксировать позицию. Такой подход экономит ресурсы и&nbsp;защищает репутацию.</p></div></div>
        </div>
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="qa-5" id="qa-5-btn">
            <span>Нужно ли мне самому ходить в&nbsp;суд и&nbsp;госорганы?</span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="qa-5" role="region" aria-labelledby="qa-5-btn"><div><p>Как правило, нет. Мы берём на&nbsp;себя сбор доказательств, переписку, подачу документов и&nbsp;взаимодействие с&nbsp;госорганами, а&nbsp;в&nbsp;суде представляем ваши интересы.</p></div></div>
        </div>
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="qa-6" id="qa-6-btn">
            <span>Как оплачивается работа в&nbsp;суде?</span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="qa-6" role="region" aria-labelledby="qa-6-btn"><div><p>Полное сопровождение гражданского дела в&nbsp;первой инстанции — от&nbsp;30&nbsp;000&nbsp;₽. Также возможна оплата по&nbsp;судодням: от&nbsp;3&nbsp;000&nbsp;₽ для частных лиц и&nbsp;от&nbsp;5&nbsp;000&nbsp;₽ для компаний за&nbsp;один судодень.</p></div></div>
        </div>
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="qa-7" id="qa-7-btn">
            <span>Вы работаете с&nbsp;компаниями?</span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="qa-7" role="region" aria-labelledby="qa-7-btn"><div><p>Да. Ведём споры компаний в&nbsp;арбитражных судах и&nbsp;сопровождаем бизнес на&nbsp;постоянной основе. Среди наших клиентов — компании из&nbsp;Омска и&nbsp;Екатеринбурга.</p></div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- cta -->
  <section class="cta" id="cta" aria-labelledby="cta-title" data-reveal>
    <img class="cta__img" src="<?php echo abr_asset( 'img/photos/contacts-omsk.jpg' ); ?>" alt="" width="1400" height="800" loading="lazy" decoding="async" aria-hidden="true" data-parallax>
    <div class="container cta__inner">
      <div class="cta__text">
        <span class="eyebrow eyebrow_light">Первая консультация</span>
        <h2 class="h2" id="cta-title">Честно оценим перспективы вашего дела</h2>
        <p>Разберём документы, объясним варианты и&nbsp;риски простым языком. Приходите в&nbsp;один из&nbsp;двух офисов в&nbsp;центре Омска или позвоните — договоримся о&nbsp;времени.</p>
        <div class="cta__actions">
          <button class="btn btn_light" type="button" data-open="form">
            Записаться на консультацию
            <svg class="icon arrow" aria-hidden="true"><use href="#i-arrow"/></svg>
          </button>
          <a class="btn btn_glass nowrap" href="tel:+79503394339">+7&nbsp;950&nbsp;339-43-39</a>
        </div>
        <ul class="cta__offices">
          <li><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg>ул.&nbsp;Ленина, 22, офис&nbsp;207</li>
          <li><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg>ул.&nbsp;Тарская, 149, офис&nbsp;103</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- contacts -->
  <section class="section section_contacts" id="contacts" aria-labelledby="contacts-title">
    <div class="container contacts">
      <div class="card contact-card" data-reveal>
        <div>
          <span class="eyebrow eyebrow_num"><b>08</b>Контакты</span>
          <h2 class="h2" id="contacts-title">Приходите или позвоните</h2>
        </div>
        <a class="big-phone" href="tel:+79503394339">+7&nbsp;950&nbsp;339-43-39</a>
        <div class="offices">
          <div class="office">
            <span class="office__icon"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg></span>
            <div class="office__body">
              <b>г. Омск, ул.&nbsp;Ленина, д.&nbsp;22, офис&nbsp;207</b>
              <div class="office__links">
                <a class="pill-link" href="https://yandex.ru/maps/?text=%D0%9E%D0%BC%D1%81%D0%BA%2C%20%D1%83%D0%BB%D0%B8%D1%86%D0%B0%20%D0%9B%D0%B5%D0%BD%D0%B8%D0%BD%D0%B0%2C%2022" target="_blank" rel="noopener">Яндекс Карты <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
                <a class="pill-link" href="https://2gis.ru/omsk/search/%D0%9B%D0%B5%D0%BD%D0%B8%D0%BD%D0%B0%2022" target="_blank" rel="noopener">2ГИС <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
              </div>
            </div>
          </div>
          <div class="office">
            <span class="office__icon"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg></span>
            <div class="office__body">
              <b>г. Омск, ул.&nbsp;Тарская, д.&nbsp;149, офис&nbsp;103</b>
              <div class="office__links">
                <a class="pill-link" href="https://yandex.ru/maps/?text=%D0%9E%D0%BC%D1%81%D0%BA%2C%20%D1%83%D0%BB%D0%B8%D1%86%D0%B0%20%D0%A2%D0%B0%D1%80%D1%81%D0%BA%D0%B0%D1%8F%2C%20149" target="_blank" rel="noopener">Яндекс Карты <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
                <a class="pill-link" href="https://2gis.ru/omsk/search/%D0%A2%D0%B0%D1%80%D1%81%D0%BA%D0%B0%D1%8F%20149" target="_blank" rel="noopener">2ГИС <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
              </div>
            </div>
          </div>
        </div>
        <div class="req-teaser">
          <div><b>Для компаний</b><span>Реквизиты для договора и&nbsp;оплаты</span></div>
          <button class="btn btn_soft btn_sm" type="button" data-open="requisites">Открыть реквизиты</button>
        </div>
        <p class="contact-note">Чтобы вас точно приняли, позвоните заранее и&nbsp;договоритесь о&nbsp;времени.</p>
      </div>

      <div class="card form-card" data-reveal style="--d:100">
        <div class="form-card__head">
          <h3>Записаться на консультацию</h3>
          <p>Оставьте телефон, и&nbsp;мы перезвоним, чтобы договориться о&nbsp;времени.</p>
        </div>
        <div class="form-wrap">
          <form class="form" data-form novalidate>
            <input type="hidden" name="topic" value="">
            <div class="field">
              <label for="c-name">Как к&nbsp;вам обращаться</label>
              <input class="input" id="c-name" name="name" type="text" autocomplete="name" placeholder="Имя" required>
              <span class="field__err" hidden>Напишите, как к&nbsp;вам обращаться</span>
            </div>
            <div class="field">
              <label for="c-phone">Телефон</label>
              <input class="input" id="c-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required data-phone>
              <span class="field__err" hidden>Проверьте номер: нужно 10&nbsp;цифр после +7</span>
            </div>
            <fieldset class="field">
              <legend>Вы обращаетесь как</legend>
              <div class="radios">
                <label><input type="radio" name="client" value="Частное лицо" id="c-client-fiz" checked data-client="fiz"><span>Частное лицо</span></label>
                <label><input type="radio" name="client" value="Компания" id="c-client-yur" data-client="yur"><span>Компания</span></label>
              </div>
            </fieldset>
            <div class="field">
              <label for="c-msg">Кратко о&nbsp;вопросе <span class="opt">необязательно</span></label>
              <textarea class="input" id="c-msg" name="message" rows="3" placeholder="Например: не&nbsp;вернули долг по&nbsp;договору подряда"></textarea>
            </div>
            <label class="check" for="c-consent">
              <input type="checkbox" id="c-consent" name="consent" value="1" required>
              <span>Даю <a href="#" class="link" data-open="consent" data-stack>согласие на&nbsp;обработку персональных данных</a> и&nbsp;принимаю <a href="#" class="link" data-open="privacy" data-stack>политику конфиденциальности</a></span>
            </label>
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <p class="form__error" role="alert" hidden></p>
            <button class="btn btn_primary btn_block" type="submit">
              <span class="btn__label">Отправить заявку</span>
              <span class="spinner" aria-hidden="true"></span>
            </button>
          </form>
          <div class="success" hidden>
            <span class="success__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
            <h4>Заявка отправлена</h4>
            <p>Перезвоним, чтобы договориться о&nbsp;времени консультации. Если вопрос срочный, позвоните: <a href="tel:+79503394339" class="nowrap">+7&nbsp;950&nbsp;339-43-39</a></p>
            <button class="btn btn_soft" type="button" data-reset-form>Отправить ещё одну</button>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- footer -->
<footer class="footer">
  <div class="container">
    <div class="footer__top">
      <div class="footer__brand">
        <a class="logo" href="#top"><span class="logo__mark" aria-hidden="true"></span><span class="logo__text">АБР Право</span></a>
        <p>Юридический центр «АБР-Права». Помогаем частным лицам и&nbsp;компаниям в&nbsp;Омске.</p>
      </div>
      <nav class="footer__nav" aria-label="Меню в подвале">
        <a href="#approach">Подход</a>
        <a href="#services">Услуги</a>
        <a href="#prices">Цены</a>
        <a href="#reviews">Отзывы</a>
        <a href="#faq">Вопросы</a>
        <a href="#contacts">Контакты</a>
      </nav>
      <div class="footer__contacts">
        <a href="tel:+79503394339" class="footer__phone">+7&nbsp;950&nbsp;339-43-39</a>
        <span>ул.&nbsp;Ленина, 22, офис&nbsp;207</span>
        <span>ул.&nbsp;Тарская, 149, офис&nbsp;103</span>
      </div>
    </div>
    <div class="footer__bottom">
      <div class="footer__legal">
        <p>© 2026 АБР Право · ИП Яковлева Елена Валерьевна · ИНН&nbsp;550522106029 · ОГРНИП&nbsp;324554300107072</p>
        <div class="footer__links">
          <button type="button" class="link link_muted" data-open="privacy">Политика конфиденциальности</button>
          <button type="button" class="link link_muted" data-open="consent">Согласие на&nbsp;обработку данных</button>
          <button type="button" class="link link_muted" data-open="requisites">Реквизиты</button>
        </div>
      </div>
      <a class="footer__dev" href="https://matsakov-victor.com/" target="_blank" rel="noopener" aria-label="Разработано с любовью — matsakov-victor.com">
        Разработано с <span class="footer__dev-emoji" aria-hidden="true">🧡</span>
        <svg class="footer__dev-logo" viewBox="0 0 267 100" aria-hidden="true" focusable="false">
          <path fill="currentColor" d="M0 0L30 0L56 59.09L82 0L140 0L166 59.09L192 0L228 0L228 100L201 100L201 47.73L178 100L154 100L131 47.73L131 100L104 100L104 18.18L68 100L44 100Z"/>
          <circle fill="#ff4625" cx="251" cy="84" r="16"/>
        </svg>
      </a>
    </div>
  </div>
</footer>

<!-- моб. панель -->
<div class="mbar" id="mbar">
  <a class="btn btn_soft mbar__call" href="tel:+79503394339" aria-label="Позвонить">
    <svg class="icon" aria-hidden="true"><use href="#i-phone"/></svg>
    Позвонить
  </a>
  <button class="btn btn_primary" type="button" data-open="form">Записаться</button>
</div>

<!-- чат в MAX -->

<a class="maxfab" href="https://max.ru/u/f9LHodD0cOIgAVQZHSA53cZ9kp2OtnRfDQL-Y5lqoQ6ET_51ZX9UUg5AYEI" target="_blank" rel="noopener" aria-label="Написать нам в мессенджере MAX" data-goal="max_click">
  <span class="maxfab__label" aria-hidden="true">Написать в&nbsp;MAX</span>
  <span class="maxfab__btn">
    <svg viewBox="0 0 100 100" width="30" height="30" aria-hidden="true" focusable="false"><path fill="#fff" fill-rule="evenodd" d="M50.7571 0.261719C78.2929 0.261719 99.8857 22.5974 99.8857 50.1474C99.8857 77.6974 77.6071 99.4903 51.0214 99.4903C41.5857 99.4903 37.0143 98.1617 29.65 92.9474C29.1429 92.5903 28.45 92.6831 28.0214 93.1403C22.3571 99.1831 7.85 103.426 7.18571 95.176C7.18571 80.7903 0 71.4474 0 49.876C0 21.5546 23.2214 0.261719 50.7571 0.261719ZM51.5286 24.8117C38.4643 24.126 28.2643 33.1974 26.0143 47.3831C24.15 59.1332 27.45 73.4546 30.2786 74.176C31.4786 74.4832 34.3571 72.276 36.4571 70.2974C36.85 69.926 37.45 69.8617 37.9071 70.1474C41.1786 72.1474 44.8786 73.6474 48.9571 73.8617C62.3714 74.5617 74.2571 64.0617 74.9643 50.6474C75.6643 37.2331 64.9429 25.5046 51.5286 24.8046V24.8117Z"/></svg>
  </span>
</a>

<!-- cookie -->
<!-- показывает js -->
<div class="cookie" id="cookie" role="region" aria-label="Уведомление о файлах cookie" hidden>
  <p class="cookie__text">Сайт использует файлы cookie, чтобы работать корректно и&nbsp;становиться удобнее. Подробнее&nbsp;— в&nbsp;<button type="button" class="link" data-open="privacy">политике конфиденциальности</button>.</p>
  <button class="btn btn_primary btn_sm cookie__ok" type="button" data-cookie-ok>Понятно</button>
</div>

<!-- модальные окна -->

<!-- моб. меню -->
<dialog class="menu" id="modal-menu" aria-label="Меню">
  <div class="menu__inner">
    <div class="menu__head">
      <a class="logo" href="#top" data-menu-link><span class="logo__mark" aria-hidden="true"></span><span class="logo__text">АБР Право</span></a>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть меню"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <nav class="menu__nav" aria-label="Меню">
      <a href="#approach" data-menu-link style="--i:0">Подход</a>
      <a href="#services" data-menu-link style="--i:1">Услуги</a>
      <a href="#prices" data-menu-link style="--i:2">Цены</a>
      <a href="#reviews" data-menu-link style="--i:3">Отзывы</a>
      <a href="#faq" data-menu-link style="--i:4">Вопросы</a>
      <a href="#contacts" data-menu-link style="--i:5">Контакты</a>
    </nav>
    <div class="menu__foot">
      <a class="big-phone" href="tel:+79503394339">+7&nbsp;950&nbsp;339-43-39</a>
      <p>ул.&nbsp;Ленина, 22, офис&nbsp;207 · ул.&nbsp;Тарская, 149, офис&nbsp;103</p>
      <button class="btn btn_primary btn_block" type="button" data-open="form">Записаться на консультацию</button>
    </div>
  </div>
</dialog>

<!-- видео, источник ставит js -->
<dialog class="vmodal" id="modal-video" data-fmt="wide" aria-labelledby="mv-title">
  <div class="vmodal__inner">
    <div class="vmodal__head">
      <h2 class="vmodal__title" id="mv-title">АБР Право за&nbsp;47&nbsp;секунд</h2>
      <div class="vmodal__actions">
        <button class="btn btn_light btn_sm" type="button" data-open="form">Записаться на&nbsp;консультацию</button>
        <button class="vmodal__close" type="button" data-close aria-label="Закрыть видео"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
      </div>
    </div>
    <div class="vmodal__frame">
      <video class="vmodal__video" controls playsinline preload="none" controlslist="nodownload" autofocus aria-label="Видео о юридическом центре АБР Право"></video>
      <div class="vmodal__end" hidden>
        <h3>Обсудим ваше дело?</h3>
        <p>Консультация от&nbsp;500&nbsp;₽. Перезвоним и&nbsp;договоримся о&nbsp;времени. Или позвоните: <a href="tel:+79503394339" class="nowrap">+7&nbsp;950&nbsp;339-43-39</a></p>
        <div class="vmodal__end-actions">
          <button class="btn btn_primary" type="button" data-open="form">Записаться на&nbsp;консультацию</button>
          <button class="btn btn_glass" type="button" data-video-replay><svg class="icon" aria-hidden="true"><use href="#i-replay"/></svg>Посмотреть ещё раз</button>
        </div>
      </div>
    </div>
  </div>
</dialog>

<!-- форма записи -->
<dialog class="modal" id="modal-form" aria-labelledby="mf-title">
  <div class="modal__inner">
    <div class="modal__head">
      <div>
        <h2 id="mf-title">Запись на консультацию</h2>
        <p class="modal__sub">Оставьте телефон, и&nbsp;мы перезвоним, чтобы договориться о&nbsp;времени. Или позвоните сами: <a href="tel:+79503394339" class="nowrap">+7&nbsp;950&nbsp;339-43-39</a></p>
      </div>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body">
      <p class="topic-chip" data-topic-label hidden></p>
      <div class="form-wrap">
        <form class="form" data-form novalidate>
          <input type="hidden" name="topic" value="">
          <div class="field">
            <label for="m-name">Как к&nbsp;вам обращаться</label>
            <input class="input" id="m-name" name="name" type="text" autocomplete="name" placeholder="Имя" required>
            <span class="field__err" hidden>Напишите, как к&nbsp;вам обращаться</span>
          </div>
          <div class="field">
            <label for="m-phone">Телефон</label>
            <input class="input" id="m-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required data-phone>
            <span class="field__err" hidden>Проверьте номер: нужно 10&nbsp;цифр после +7</span>
          </div>
          <fieldset class="field">
            <legend>Вы обращаетесь как</legend>
            <div class="radios">
              <label><input type="radio" name="client" value="Частное лицо" id="m-client-fiz" checked data-client="fiz"><span>Частное лицо</span></label>
              <label><input type="radio" name="client" value="Компания" id="m-client-yur" data-client="yur"><span>Компания</span></label>
            </div>
          </fieldset>
          <div class="field">
            <label for="m-msg">Кратко о&nbsp;вопросе <span class="opt">необязательно</span></label>
            <textarea class="input" id="m-msg" name="message" rows="3" placeholder="Например: не&nbsp;вернули долг по&nbsp;договору подряда"></textarea>
          </div>
          <label class="check" for="m-consent">
            <input type="checkbox" id="m-consent" name="consent" value="1" required>
            <span>Даю <a href="#" class="link" data-open="consent" data-stack>согласие на&nbsp;обработку персональных данных</a> и&nbsp;принимаю <a href="#" class="link" data-open="privacy" data-stack>политику конфиденциальности</a></span>
          </label>
          <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
          <p class="form__error" role="alert" hidden></p>
          <button class="btn btn_primary btn_block" type="submit">
            <span class="btn__label">Отправить заявку</span>
            <span class="spinner" aria-hidden="true"></span>
          </button>
        </form>
        <div class="success" hidden>
          <span class="success__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
          <h4>Заявка отправлена</h4>
          <p>Перезвоним, чтобы договориться о&nbsp;времени консультации. Если вопрос срочный, позвоните: <a href="tel:+79503394339" class="nowrap">+7&nbsp;950&nbsp;339-43-39</a></p>
          <button class="btn btn_soft" type="button" data-close>Закрыть</button>
        </div>
      </div>
    </div>
  </div>
</dialog>

<!-- услуга, заполняет js -->
<dialog class="modal" id="modal-service" aria-labelledby="ms-title">
  <div class="modal__inner">
    <div class="modal__head">
      <div class="smodal__head">
        <span class="service__icon" data-ms-icon></span>
        <h2 id="ms-title" data-ms-title>Услуга</h2>
      </div>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body">
      <p class="smodal__lead" data-ms-lead></p>
      <h3 class="smodal__sub">Что входит</h3>
      <ul class="smodal__list" data-ms-list></ul>
      <h3 class="smodal__sub">Стоимость</h3>
      <div class="smodal__prices" data-ms-prices></div>
      <p class="smodal__note">Цены указаны «от». Точную стоимость назовём на&nbsp;консультации.</p>
    </div>
    <div class="modal__foot">
      <button class="btn btn_primary btn_block" type="button" data-open="form" data-ms-cta>
        Записаться на консультацию
        <svg class="icon arrow" aria-hidden="true"><use href="#i-arrow"/></svg>
      </button>
    </div>
  </div>
</dialog>

<!-- письмо, заполняет js -->
<dialog class="modal modal_wide" id="modal-letter" aria-labelledby="ml-title">
  <div class="modal__inner">
    <div class="modal__head">
      <div>
        <span class="tag" data-ml-tag></span>
        <h2 id="ml-title" data-ml-title>Письмо</h2>
        <p class="modal__sub" data-ml-meta></p>
      </div>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body letter">
      <div class="letter__text">
        <div class="letter__quotes" data-ml-quotes></div>
        <p class="letter__sign" data-ml-sign></p>
        <a class="btn btn_soft" data-ml-pdf href="#" target="_blank" rel="noopener">
          <svg class="icon" aria-hidden="true"><use href="#i-file"/></svg>
          Открыть оригинал (PDF)
        </a>
      </div>
      <figure class="letter__scan">
        <img data-ml-img src="" alt="" width="1200" height="1697" decoding="async">
      </figure>
    </div>
  </div>
</dialog>

<!-- реквизиты -->
<dialog class="modal" id="modal-requisites" aria-labelledby="mr-title">
  <div class="modal__inner">
    <div class="modal__head">
      <h2 id="mr-title">Реквизиты</h2>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body">
      <dl class="req" id="req-list">
        <div><dt>Наименование</dt><dd>Юридический центр «АБР-Права»</dd></div>
        <div><dt>Индивидуальный предприниматель</dt><dd>Яковлева Елена Валерьевна</dd></div>
        <div><dt>ИНН</dt><dd>550522106029</dd></div>
        <div><dt>ОГРНИП</dt><dd>324554300107072</dd></div>
        <div><dt>Адреса</dt><dd>г. Омск, ул. Ленина, д. 22, офис 207<br>г. Омск, ул. Тарская, д. 149, офис 103</dd></div>
        <div><dt>Телефон</dt><dd>+7 950 339-43-39</dd></div>
        <div><dt>Банк</dt><dd>ООО «Банк Точка»</dd></div>
        <div><dt>Расчётный счёт</dt><dd>40802810220000521213</dd></div>
        <div><dt>Корреспондентский счёт</dt><dd>30101810745374525104</dd></div>
        <div><dt>БИК</dt><dd>044525104</dd></div>
      </dl>
    </div>
    <div class="modal__foot">
      <button class="btn btn_soft btn_block" type="button" data-copy="#req-list">
        <svg class="icon" aria-hidden="true"><use href="#i-copy"/></svg>
        <span data-copy-label>Скопировать реквизиты</span>
      </button>
    </div>
  </div>
</dialog>

<!-- политика -->
<dialog class="modal modal_doc" id="modal-privacy" aria-labelledby="mp-title">
  <div class="modal__inner">
    <div class="modal__head">
      <h2 id="mp-title">Политика конфиденциальности</h2>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body doc">
      <p class="doc__date">Редакция от 16 ноября 2026 года</p>

      <h3>1. Общие положения</h3>
      <p>1.1. Настоящая политика определяет порядок обработки и&nbsp;меры по&nbsp;защите персональных данных пользователей сайта юридического центра «АБР-Права» (далее — Сайт) в&nbsp;соответствии с&nbsp;Федеральным законом от&nbsp;27.07.2006 №&nbsp;152-ФЗ «О&nbsp;персональных данных».</p>
      <p>1.2. Оператор персональных данных — индивидуальный предприниматель Яковлева Елена Валерьевна, ИНН&nbsp;550522106029, ОГРНИП&nbsp;324554300107072, адрес: г.&nbsp;Омск, ул.&nbsp;Ленина, д.&nbsp;22, офис&nbsp;207, телефон: +7&nbsp;950&nbsp;339-43-39 (далее — Оператор).</p>
      <p>1.3. Отправляя заявку на&nbsp;Сайте, пользователь подтверждает, что ознакомился с&nbsp;настоящей политикой.</p>

      <h3>2. Какие данные мы обрабатываем</h3>
      <p>2.1. Имя или иное обращение, указанное пользователем.</p>
      <p>2.2. Номер телефона.</p>
      <p>2.3. Сведения, которые пользователь добровольно сообщает в&nbsp;поле «Кратко о&nbsp;вопросе», а&nbsp;также отметку о&nbsp;том, обращается он как частное лицо или от&nbsp;имени компании.</p>
      <p>2.4. Оператор не&nbsp;просит указывать в&nbsp;заявке специальные категории персональных данных. Подробности дела обсуждаются на&nbsp;консультации.</p>
      <p>2.5. Файлы cookie и&nbsp;обезличенные сведения о&nbsp;посещении Сайта (подробнее&nbsp;— в&nbsp;разделе&nbsp;8).</p>

      <h3>3. Цели обработки</h3>
      <p>3.1. Связь с&nbsp;пользователем по&nbsp;его заявке, запись на&nbsp;консультацию, ответ на&nbsp;обращение.</p>
      <p>3.2. Подготовка к&nbsp;заключению договора на&nbsp;оказание юридических услуг по&nbsp;инициативе пользователя.</p>
      <p>3.3. Обеспечение работы Сайта, анализ его посещаемости и&nbsp;оценка эффективности рекламы.</p>

      <h3>4. Правовые основания</h3>
      <p>4.1. Согласие пользователя на&nbsp;обработку персональных данных, которое он даёт отдельно, отмечая соответствующее поле в&nbsp;форме заявки.</p>
      <p>4.2. Необходимость обработки для заключения договора по&nbsp;инициативе пользователя (п.&nbsp;5 ч.&nbsp;1 ст.&nbsp;6 Закона №&nbsp;152-ФЗ).</p>

      <h3>5. Порядок и&nbsp;условия обработки</h3>
      <p>5.1. Оператор осуществляет сбор, запись, систематизацию, накопление, хранение, уточнение, использование, удаление и&nbsp;уничтожение персональных данных с&nbsp;использованием средств автоматизации и&nbsp;без них.</p>
      <p>5.2. Запись, систематизация, накопление, хранение, уточнение и&nbsp;извлечение персональных данных граждан Российской Федерации осуществляются с&nbsp;использованием баз данных, находящихся на&nbsp;территории Российской Федерации.</p>
      <p>5.3. Оператор не&nbsp;передаёт персональные данные третьим лицам, кроме случаев, предусмотренных законодательством Российской Федерации.</p>
      <p>5.4. Персональные данные обрабатываются до&nbsp;достижения целей обработки или до&nbsp;отзыва согласия, после чего уничтожаются в&nbsp;сроки, установленные законом.</p>

      <h3>6. Права пользователя</h3>
      <p>6.1. Пользователь вправе получить сведения об&nbsp;обработке своих персональных данных, потребовать их уточнения, блокирования или уничтожения, если данные неполные, устаревшие, неточные или не&nbsp;нужны для заявленной цели.</p>
      <p>6.2. Пользователь вправе в&nbsp;любой момент отозвать согласие, направив Оператору письменное заявление по&nbsp;адресу, указанному в&nbsp;п.&nbsp;1.2.</p>
      <p>6.3. Пользователь вправе обжаловать действия Оператора в&nbsp;Роскомнадзоре или в&nbsp;суде.</p>

      <h3>7. Защита данных</h3>
      <p>7.1. Оператор принимает правовые, организационные и&nbsp;технические меры для защиты персональных данных от&nbsp;неправомерного доступа, уничтожения, изменения, блокирования, копирования и&nbsp;распространения.</p>
      <p>7.2. Доступ к&nbsp;персональным данным имеют только лица, которым он необходим для обработки заявки.</p>

      <h3>8. Файлы cookie</h3>
      <p>8.1. Сайт использует файлы cookie и&nbsp;похожие технологии (локальное хранилище браузера)&nbsp;— небольшие файлы, которые сохраняются на&nbsp;устройстве пользователя.</p>
      <p>8.2. Технические cookie запоминают настройки: например, выбранные цены «Физлицам» или «Бизнесу» и&nbsp;то, что пользователь ознакомился с&nbsp;уведомлением о&nbsp;cookie. Без них Сайт работает менее удобно.</p>
      <p>8.3. Аналитические cookie устанавливает сервис веб-аналитики Яндекс&nbsp;Метрика (ООО «Яндекс»). Он&nbsp;собирает обезличенные сведения о&nbsp;посещениях: просмотренные страницы, время на&nbsp;Сайте, тип устройства и&nbsp;браузера, примерный регион, источник перехода. Эти сведения помогают понять, какие разделы полезны посетителям, и&nbsp;оценить эффективность рекламы; Оператор не&nbsp;использует их, чтобы установить личность пользователя. Яндекс обрабатывает эти данные в&nbsp;соответствии со&nbsp;своей <a class="link" href="https://yandex.ru/legal/confidential/" target="_blank" rel="noopener">политикой конфиденциальности</a>.</p>
      <p>8.4. Пользователь может запретить или удалить cookie в&nbsp;настройках браузера, а&nbsp;отказаться от&nbsp;сбора данных Яндекс&nbsp;Метрикой&nbsp;— с&nbsp;помощью <a class="link" href="https://yandex.ru/support/metrica/general/opt-out.html" target="_blank" rel="noopener">блокировщика Яндекс&nbsp;Метрики</a>. Часть функций Сайта при этом может работать некорректно.</p>
      <p>8.5. Формы на&nbsp;Сайте защищены от&nbsp;автоматических заявок сервисом Yandex SmartCaptcha (ООО «Яндекс»). При отправке формы сервис обрабатывает технические сведения об&nbsp;устройстве и&nbsp;браузере Пользователя, его IP-адрес и&nbsp;cookie, чтобы отличить человека от&nbsp;программы. Содержимое заявки сервису не&nbsp;передаётся.</p>

      <h3>9. Заключительные положения</h3>
      <p>9.1. Оператор вправе изменять настоящую политику. Действующая редакция всегда доступна на&nbsp;Сайте.</p>
      <p>9.2. Вопросы об&nbsp;обработке персональных данных можно задать по&nbsp;телефону +7&nbsp;950&nbsp;339-43-39 или письменно по&nbsp;адресу Оператора.</p>
    </div>
  </div>
</dialog>

<!-- согласие -->
<dialog class="modal modal_doc" id="modal-consent" aria-labelledby="mc-title">
  <div class="modal__inner">
    <div class="modal__head">
      <h2 id="mc-title">Согласие на&nbsp;обработку персональных данных</h2>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body doc">
      <p>Отправляя заявку на&nbsp;сайте юридического центра «АБР-Права», я&nbsp;свободно, своей волей и&nbsp;в&nbsp;своём интересе даю согласие индивидуальному предпринимателю Яковлевой Елене Валерьевне (ИНН&nbsp;550522106029, ОГРНИП&nbsp;324554300107072, адрес: г.&nbsp;Омск, ул.&nbsp;Ленина, д.&nbsp;22, офис&nbsp;207) на&nbsp;обработку моих персональных данных на&nbsp;следующих условиях.</p>
      <h3>Какие данные</h3>
      <p>Имя или иное обращение, номер телефона, сведения, указанные мной в&nbsp;заявке.</p>
      <h3>Цель</h3>
      <p>Связь со&nbsp;мной по&nbsp;заявке, запись на&nbsp;консультацию, ответ на&nbsp;обращение, подготовка к&nbsp;заключению договора на&nbsp;оказание юридических услуг.</p>
      <h3>Действия с&nbsp;данными</h3>
      <p>Сбор, запись, систематизация, накопление, хранение, уточнение, извлечение, использование, удаление и&nbsp;уничтожение, с&nbsp;использованием средств автоматизации и&nbsp;без них. Передача третьим лицам — только в&nbsp;случаях, предусмотренных законом.</p>
      <h3>Срок</h3>
      <p>Согласие действует до&nbsp;достижения целей обработки или до&nbsp;его отзыва. Я&nbsp;могу отозвать согласие в&nbsp;любой момент, направив письменное заявление по&nbsp;адресу оператора.</p>
      <p>Я&nbsp;подтверждаю, что ознакомлен с&nbsp;<a href="#" class="link" data-open="privacy" data-stack>политикой конфиденциальности</a>.</p>
    </div>
  </div>
</dialog>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
