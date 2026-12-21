<?php
/**
 * услуга, заполняет js
 */
?>
<dialog class="modal" id="modal-service" aria-labelledby="ms-title">
  <div class="modal__inner">
    <div class="modal__head">
      <div class="smodal__head">
        <span class="service__icon" data-ms-icon></span>
        <h2 id="ms-title" data-ms-title>Услуга</h2>
      </div>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body">
      <p class="smodal__lead" data-ms-lead></p>
      <h3 class="smodal__sub">Что входит</h3>
      <ul class="smodal__list" data-ms-list></ul>
      <h3 class="smodal__sub">Стоимость</h3>
      <div class="smodal__prices" data-ms-prices></div>
      <p class="smodal__note">Цены указаны «от». Точную стоимость назовём на&nbsp;консультации.</p>
    </div>
    <div class="modal__foot">
      <button class="btn btn_primary btn_block" type="button" data-open="form" data-ms-cta>
        Записаться на консультацию
        <svg class="icon arrow" aria-hidden="true"><use href="#i-arrow"/></svg>
      </button>
    </div>
  </div>
</dialog>
