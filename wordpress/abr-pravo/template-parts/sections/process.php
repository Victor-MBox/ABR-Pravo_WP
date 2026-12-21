<?php
/**
 * этапы работы
 */
?>
<section class="section section_deep section_process" id="process" aria-labelledby="process-title">
  <div class="container">
    <div class="section-head" data-reveal>
      <div>
        <span class="eyebrow eyebrow_num"><b>03</b>Как мы работаем</span>
        <h2 class="h2" id="process-title"><?php echo abr_home_text( 'process_title' ); ?></h2>
      </div>
      <p class="lead"><?php echo abr_home_text( 'process_lead' ); ?></p>
    </div>
    <ol class="steps">
      <?php foreach ( abr_home_rows( 'process_steps' ) as $abr_i => $abr_step ) : ?>
        <li class="step" data-reveal style="--d:<?php echo (int) $abr_i * 120; ?>">
          <span class="step__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $abr_i + 1 ) ); ?></span>
          <h3><?php echo esc_html( $abr_step[0] ); ?></h3>
          <p><?php echo esc_html( $abr_step[1] ); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
