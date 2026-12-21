<?php
/**
 * нижняя панель на телефоне
 */
?>
<div class="mbar" id="mbar">
  <a class="btn btn_soft mbar__call" href="<?php echo esc_attr( abr_phone_link() ); ?>" aria-label="Позвонить">
    <svg class="icon" aria-hidden="true"><use href="#i-phone"/></svg>
    Позвонить
  </a>
  <button class="btn btn_primary" type="button" data-open="form">Записаться</button>
</div>
