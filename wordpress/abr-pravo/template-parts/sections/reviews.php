<?php
/**
 * отзывы, письма
 */

$abr_letters = abr_get_posts( 'abr_letter' );

if ( ! $abr_letters ) {
	return;
}
?>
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
      <?php foreach ( $abr_letters as $abr_i => $abr_letter ) : ?>
        <?php
        $abr_id      = $abr_letter->ID;
        $abr_company = get_the_title( $abr_letter );
        ?>
        <button class="card review" type="button" data-open="letter" data-letter="<?php echo (int) $abr_id; ?>" data-reveal style="--d:<?php echo (int) $abr_i * 80; ?>">
          <span class="review__scan"><?php echo wp_get_attachment_image( (int) abr_field( 'scan', $abr_id ), 'abr-letter', false, array( 'alt' => 'Благодарственное письмо ' . $abr_company ) ); ?></span>
          <span class="review__body">
            <span class="tag"><?php echo esc_html( abr_field( 'tag', $abr_id ) ); ?></span>
            <h3><?php echo esc_html( $abr_company ); ?></h3>
            <span class="review__meta"><?php echo esc_html( abr_field( 'place', $abr_id ) ); ?></span>
            <span class="review__quote">«<?php echo esc_html( abr_field( 'quote', $abr_id ) ); ?>».</span>
            <span class="review__more">Читать письмо <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>
