<?php
/**
 * призыв
 */
?>
<section class="cta" id="cta" aria-labelledby="cta-title" data-reveal>
  <?php
  // фон, для скринридера скрыт
  echo abr_home_image(
    'cta_photo',
    array(
      'class'         => 'cta__img',
      'alt'           => '',
      'sizes'         => '(max-width: 680px) 200vw, 100vw',
      'loading'       => 'lazy',
      'aria-hidden'   => 'true',
      'data-parallax' => '',
    )
  );
  ?>
  <div class="container cta__inner">
    <div class="cta__text">
      <span class="eyebrow eyebrow_light">Первая консультация</span>
      <h2 class="h2" id="cta-title"><?php echo abr_home_text( 'cta_title' ); ?></h2>
      <p><?php echo abr_home_text( 'cta_text' ); ?></p>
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
