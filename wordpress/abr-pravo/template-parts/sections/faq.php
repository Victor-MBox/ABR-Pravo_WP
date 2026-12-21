<?php
/**
 * вопросы
 */
?>
<section class="section section_white section_faq" id="faq" aria-labelledby="faq-title">
  <div class="container faq">
    <div class="faq__side" data-reveal>
      <span class="eyebrow eyebrow_num"><b>07</b>Вопросы</span>
      <h2 class="h2" id="faq-title"><?php echo abr_home_text( 'faq_title' ); ?></h2>
      <div class="card ask">
        <p><?php echo abr_home_text( 'faq_ask' ); ?></p>
        <a class="ask__phone" href="<?php echo esc_attr( abr_phone_link() ); ?>"><?php echo abr_phone_html(); ?></a>
        <button class="btn btn_primary btn_block" type="button" data-open="form">Записаться на консультацию</button>
      </div>
    </div>
    <div class="faq__list" data-reveal style="--d:100">
      <?php foreach ( abr_get_posts( 'abr_faq' ) as $abr_i => $abr_faq ) : ?>
        <?php $abr_qa = 'qa-' . ( $abr_i + 1 ); ?>
        <div class="qa">
          <button class="qa__q" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $abr_qa ); ?>" id="<?php echo esc_attr( $abr_qa ); ?>-btn">
            <span><?php echo esc_html( get_the_title( $abr_faq ) ); ?></span>
            <span class="qa__icon"><svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></span>
          </button>
          <div class="qa__a" id="<?php echo esc_attr( $abr_qa ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $abr_qa ); ?>-btn"><div><?php echo wp_kses_post( apply_filters( 'the_content', $abr_faq->post_content ) ); ?></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
