<?php
/**
 * цены
 */

$abr_prices = abr_prices_by_group();
?>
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
      <?php foreach ( abr_price_groups() as $abr_key => $abr_title ) : ?>
        <?php
        if ( empty( $abr_prices[ $abr_key ] ) ) {
          continue;
        }
        ?>
        <div class="pgroup">
          <h3><?php echo esc_html( $abr_title ); ?></h3>
          <ul>
            <?php foreach ( $abr_prices[ $abr_key ] as $abr_price ) : ?>
              <?php
              $abr_id   = $abr_price->ID;
              $abr_note = abr_field( 'note', $abr_id );
              ?>
              <li class="prow">
                <span>
                  <?php echo esc_html( get_the_title( $abr_price ) ); ?>
                  <?php if ( $abr_note ) : ?>
                    <small><?php echo esc_html( $abr_note ); ?></small>
                  <?php endif; ?>
                </span>
                <span class="price"><span class="p-fiz"><?php echo abr_price_html( abr_field( 'price_fiz', $abr_id ) ); ?></span><span class="p-yur"><?php echo abr_price_html( abr_field( 'price_yur', $abr_id ) ); ?></span></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
