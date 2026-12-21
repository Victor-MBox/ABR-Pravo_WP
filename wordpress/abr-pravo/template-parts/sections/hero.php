<?php
/**
 * первый экран
 */
?>
<section class="hero bleed" id="top">
  <div class="hero__text">
    <span class="chip" data-hero style="--d:0"><?php echo abr_home_text( 'hero_chip' ); ?></span>
    <h1 class="hero__title">
      <?php foreach ( abr_lines( abr_home( 'hero_title' ) ) as $abr_i => $abr_line ) : ?>
        <?php
        // строка в *звёздочках* — цветная
        $abr_accent = '*' === substr( $abr_line, 0, 1 );
        ?>
        <span class="line"><span style="--i:<?php echo (int) $abr_i; ?>"<?php echo $abr_accent ? ' class="accent"' : ''; ?>><?php echo esc_html( trim( $abr_line, '* ' ) ); ?></span></span>
      <?php endforeach; ?>
    </h1>
    <p class="hero__lead" data-hero style="--d:450"><?php echo abr_home_text( 'hero_lead' ); ?></p>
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
      <?php foreach ( abr_lines( abr_home( 'hero_perks' ) ) as $abr_perk ) : ?>
        <li><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg><?php echo esc_html( $abr_perk ); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <figure class="hero__media">
    <?php
    // первое фото на экране: без lazy, с приоритетом
    // sizes с запасом: фото режется по высоте (cover)
    echo abr_home_image(
      'hero_photo',
      array(
        'sizes'         => '(max-width: 1024px) 100vw, 75vw',
        'loading'       => false,
        'fetchpriority' => 'high',
      )
    );
    ?>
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
      <?php foreach ( abr_get_posts( 'abr_price' ) as $abr_price ) : ?>
        <?php
        // на первом экране только строки с коротким названием
        $abr_short = abr_field( 'hero_title', $abr_price->ID );

        if ( ! $abr_short ) {
          continue;
        }
        ?>
        <li class="prow"><span><?php echo esc_html( $abr_short ); ?></span><span class="price"><span class="p-fiz"><?php echo abr_price_html( abr_field( 'price_fiz', $abr_price->ID ) ); ?></span><span class="p-yur"><?php echo abr_price_html( abr_field( 'price_yur', $abr_price->ID ) ); ?></span></span></li>
      <?php endforeach; ?>
    </ul>
    <a class="more-link" href="#prices">Весь прайс <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></a>
  </aside>
</section>
