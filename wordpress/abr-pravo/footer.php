<?php
/**
 * подвал, окна
 */
?>
<footer class="footer">
  <div class="container">
    <div class="footer__top">
      <div class="footer__brand">
        <a class="logo" href="<?php echo esc_url( abr_anchor( '#top' ) ); ?>"><span class="logo__mark" aria-hidden="true"></span><span class="logo__text">АБР Право</span></a>
        <p>Юридический центр «АБР-Права». Помогаем частным лицам и&nbsp;компаниям в&nbsp;Омске.</p>
      </div>
      <nav class="footer__nav" aria-label="Меню в подвале">
        <?php foreach ( abr_menu_items( 'footer' ) as $item ) : ?>
          <a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="footer__contacts">
        <a href="<?php echo esc_attr( abr_phone_link() ); ?>" class="footer__phone"><?php echo abr_phone_html(); ?></a>
        <span><?php echo esc_html( abr_contact( 'address_1' ) ); ?></span>
        <span><?php echo esc_html( abr_contact( 'address_2' ) ); ?></span>
      </div>
    </div>
    <div class="footer__bottom">
      <div class="footer__legal">
        <p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · ИП <?php echo esc_html( abr_contact( 'owner' ) ); ?> · ИНН&nbsp;<?php echo esc_html( abr_contact( 'inn' ) ); ?> · ОГРНИП&nbsp;<?php echo esc_html( abr_contact( 'ogrnip' ) ); ?></p>
        <div class="footer__links">
          <button type="button" class="link link_muted" data-open="privacy">Политика конфиденциальности</button>
          <button type="button" class="link link_muted" data-open="consent">Согласие на&nbsp;обработку данных</button>
          <button type="button" class="link link_muted" data-open="requisites">Реквизиты</button>
        </div>
      </div>
      <a class="footer__dev" href="https://matsakov-victor.com/" target="_blank" rel="noopener" aria-label="Разработано с любовью — matsakov-victor.com">
        Разработано с <span class="footer__dev-emoji" aria-hidden="true">🧡</span>
        <svg class="footer__dev-logo" viewBox="0 0 267 100" aria-hidden="true" focusable="false">
          <path fill="currentColor" d="M0 0L30 0L56 59.09L82 0L140 0L166 59.09L192 0L228 0L228 100L201 100L201 47.73L178 100L154 100L131 47.73L131 100L104 100L104 18.18L68 100L44 100Z"/>
          <circle fill="#ff4625" cx="251" cy="84" r="16"/>
        </svg>
      </a>
    </div>
  </div>
</footer>

<?php
get_template_part( 'template-parts/mobile-bar' );
get_template_part( 'template-parts/max-button' );
get_template_part( 'template-parts/cookie' );

// модальные окна
$abr_modals = array( 'menu', 'video', 'form', 'service', 'letter', 'requisites' );

foreach ( $abr_modals as $abr_modal ) {
	get_template_part( 'template-parts/modals/' . $abr_modal );
}

// политика и согласие: текст из страниц
foreach ( array( 'privacy', 'consent' ) as $abr_doc ) {
	get_template_part( 'template-parts/modals/doc', null, array( 'name' => $abr_doc ) );
}
?>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
