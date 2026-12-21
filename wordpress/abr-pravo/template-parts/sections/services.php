<?php
/**
 * услуги
 */

$abr_services = abr_get_posts( 'abr_service' );

// нет услуг — секцию не выводим
if ( ! $abr_services ) {
	return;
}
?>
<section class="section" id="services" aria-labelledby="services-title">
  <div class="container">
    <div class="section-head" data-reveal>
      <div>
        <span class="eyebrow eyebrow_num"><b>02</b>Услуги</span>
        <h2 class="h2" id="services-title">Чем мы помогаем</h2>
      </div>
      <p class="lead">Работаем с&nbsp;частными лицами и&nbsp;компаниями. Нажмите на&nbsp;услугу, чтобы посмотреть, что входит в&nbsp;работу и&nbsp;сколько она стоит.</p>
    </div>

    <div class="services">
      <?php foreach ( $abr_services as $abr_i => $abr_service ) : ?>
        <?php
        $abr_id    = $abr_service->ID;
        $abr_photo = has_post_thumbnail( $abr_service );
        ?>
        <button class="card service<?php echo $abr_photo ? ' service_wide' : ''; ?>" type="button" data-open="service" data-service="<?php echo (int) $abr_id; ?>" data-reveal style="--d:<?php echo (int) ( $abr_i % 3 ) * 70; ?>">
          <span class="service__icon"><svg class="icon" aria-hidden="true"><use href="#i-<?php echo esc_attr( abr_field( 'icon', $abr_id ) ); ?>"/></svg></span>
          <h3><?php echo esc_html( get_the_title( $abr_service ) ); ?></h3>
          <p><?php echo esc_html( abr_field( 'card_text', $abr_id ) ); ?></p>
          <span class="service__foot">
            <span class="price"><span class="p-fiz"><?php echo abr_price_html( abr_field( 'price_fiz', $abr_id ) ); ?></span><span class="p-yur"><?php echo abr_price_html( abr_field( 'price_yur', $abr_id ) ); ?></span></span>
            <span class="service__go"><svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
          <?php if ( $abr_photo ) : ?>
            <span class="service__photo"><?php echo get_the_post_thumbnail( $abr_service, 'medium_large', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></span>
          <?php endif; ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>
