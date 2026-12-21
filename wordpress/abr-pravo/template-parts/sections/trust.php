<?php
/**
 * цифры и клиенты
 */

$abr_clients = abr_lines( abr_home( 'clients' ) );
?>
<section class="trust" aria-labelledby="results-title">
  <div class="container">
    <h2 class="sr-only" id="results-title">Результаты</h2>
    <div class="stats" data-reveal>
      <?php foreach ( abr_home_rows( 'stats' ) as $abr_stat ) : ?>
        <div class="stat">
          <b><?php echo abr_stat_html( $abr_stat[0] ); ?></b>
          <p><?php echo esc_html( $abr_stat[1] ); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="clients" data-reveal style="--d:120">
      <span class="clients__label">Нам доверяют</span>
      <div class="marquee">
        <?php // вторая дорожка — копия для бесшовной прокрутки ?>
        <?php foreach ( array( false, true ) as $abr_copy ) : ?>
          <div class="marquee__track"<?php echo $abr_copy ? ' aria-hidden="true"' : ''; ?>>
            <?php foreach ( $abr_clients as $abr_client ) : ?>
              <span><?php echo esc_html( $abr_client ); ?></span>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
