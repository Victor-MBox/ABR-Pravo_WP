<?php
/**
 * видео
 */
?>
<dialog class="vmodal" id="modal-video" data-fmt="wide" aria-labelledby="mv-title">
  <div class="vmodal__inner">
    <div class="vmodal__head">
      <h2 class="vmodal__title" id="mv-title">АБР Право за&nbsp;47&nbsp;секунд</h2>
      <div class="vmodal__actions">
        <button class="btn btn_light btn_sm" type="button" data-open="form">Записаться на&nbsp;консультацию</button>
        <button class="vmodal__close" type="button" data-close aria-label="Закрыть видео"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
      </div>
    </div>
    <div class="vmodal__frame">
      <video class="vmodal__video" controls playsinline preload="none" controlslist="nodownload" autofocus aria-label="Видео о юридическом центре АБР Право"></video>
      <div class="vmodal__end" hidden>
        <h3>Обсудим ваше дело?</h3>
        <p>Консультация от&nbsp;500&nbsp;₽. Перезвоним и&nbsp;договоримся о&nbsp;времени. Или позвоните: <a href="<?php echo esc_attr( abr_phone_link() ); ?>" class="nowrap"><?php echo abr_phone_html(); ?></a></p>
        <div class="vmodal__end-actions">
          <button class="btn btn_primary" type="button" data-open="form">Записаться на&nbsp;консультацию</button>
          <button class="btn btn_glass" type="button" data-video-replay><svg class="icon" aria-hidden="true"><use href="#i-replay"/></svg>Посмотреть ещё раз</button>
        </div>
      </div>
    </div>
  </div>
</dialog>
