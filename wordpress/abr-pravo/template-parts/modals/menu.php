<?php
/**
 * моб. меню
 */
?>
<dialog class="menu" id="modal-menu" aria-label="Меню">
  <div class="menu__inner">
    <div class="menu__head">
      <a class="logo" href="#top" data-menu-link><span class="logo__mark" aria-hidden="true"></span><span class="logo__text">АБР Право</span></a>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть меню"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <nav class="menu__nav" aria-label="Меню">
      <?php // --i — задержка анимации пункта ?>
      <?php foreach ( abr_menu_items( 'header' ) as $i => $item ) : ?>
        <a href="<?php echo esc_url( $item['url'] ); ?>" data-menu-link style="--i:<?php echo (int) $i; ?>"><?php echo esc_html( $item['title'] ); ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="menu__foot">
      <a class="big-phone" href="tel:+79503394339">+7&nbsp;950&nbsp;339-43-39</a>
      <p>ул.&nbsp;Ленина, 22, офис&nbsp;207 · ул.&nbsp;Тарская, 149, офис&nbsp;103</p>
      <button class="btn btn_primary btn_block" type="button" data-open="form">Записаться на консультацию</button>
    </div>
  </div>
</dialog>
