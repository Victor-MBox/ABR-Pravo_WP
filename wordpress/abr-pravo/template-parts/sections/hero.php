<?php
/**
 * первый экран
 */
?>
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
