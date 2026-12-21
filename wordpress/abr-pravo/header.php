<?php
/**
 * шапка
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


<div class="ambient" aria-hidden="true"><span></span><span></span><span></span></div>

<?php get_template_part( 'template-parts/sprite' ); ?>

<a class="skip-link" href="#main">Перейти к содержанию</a>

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
