<?php
/**
 * призыв
 */
?>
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
        <a class="btn btn_glass nowrap" href="<?php echo esc_attr( abr_phone_link() ); ?>"><?php echo abr_phone_html(); ?></a>
      </div>
      <ul class="cta__offices">
        <li><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( abr_contact( 'address_1' ) ); ?></li>
        <li><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg><?php echo esc_html( abr_contact( 'address_2' ) ); ?></li>
      </ul>
    </div>
  </div>
</section>
