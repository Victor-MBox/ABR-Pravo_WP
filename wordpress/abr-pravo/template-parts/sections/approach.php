<?php
/**
 * подход
 */
?>
<section class="section section_white" id="approach" aria-labelledby="approach-title">
  <div class="approach bleed">
    <figure class="approach__media" data-reveal>
      <?php
      echo abr_home_image(
        'approach_photo',
        array(
          'sizes'   => '(max-width: 1024px) 100vw, 42vw',
          'loading' => 'lazy',
        )
      );
      ?>
      <figcaption class="photo-chip"><?php echo abr_home_text( 'approach_chip' ); ?></figcaption>
    </figure>
    <div class="approach__head" data-reveal style="--d:80">
      <span class="eyebrow eyebrow_num"><b>01</b>Подход</span>
      <h2 class="h2" id="approach-title"><?php echo abr_home_text( 'approach_title' ); ?></h2>
      <p class="lead"><?php echo abr_home_text( 'approach_lead' ); ?></p>
    </div>
    <ol class="principles approach__list" data-reveal style="--d:160">
      <?php foreach ( abr_home_rows( 'approach_list' ) as $abr_item ) : ?>
        <li>
          <h3><?php echo esc_html( $abr_item[0] ); ?></h3>
          <p><?php echo esc_html( $abr_item[1] ); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
