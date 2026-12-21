<?php
/**
 * форма записи
 */
?>
<dialog class="modal" id="modal-form" aria-labelledby="mf-title">
  <div class="modal__inner">
    <div class="modal__head">
      <div>
        <h2 id="mf-title">Запись на консультацию</h2>
        <p class="modal__sub">Оставьте телефон, и&nbsp;мы перезвоним, чтобы договориться о&nbsp;времени. Или позвоните сами: <a href="<?php echo esc_attr( abr_phone_link() ); ?>" class="nowrap"><?php echo abr_phone_html(); ?></a></p>
      </div>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body">
      <p class="topic-chip" data-topic-label hidden></p>
      <div class="form-wrap">
        <?php get_template_part( 'template-parts/form', null, array( 'prefix' => 'm' ) ); ?>
        <div class="success" hidden>
          <span class="success__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
          <h4>Заявка отправлена</h4>
          <p>Перезвоним, чтобы договориться о&nbsp;времени консультации. Если вопрос срочный, позвоните: <a href="<?php echo esc_attr( abr_phone_link() ); ?>" class="nowrap"><?php echo abr_phone_html(); ?></a></p>
          <button class="btn btn_soft" type="button" data-close>Закрыть</button>
        </div>
      </div>
    </div>
  </div>
</dialog>
