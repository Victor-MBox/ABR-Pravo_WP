<?php
/**
 * реквизиты
 */
?>
<dialog class="modal" id="modal-requisites" aria-labelledby="mr-title">
  <div class="modal__inner">
    <div class="modal__head">
      <h2 id="mr-title">Реквизиты</h2>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body">
      <dl class="req" id="req-list">
        <div><dt>Наименование</dt><dd>Юридический центр «АБР-Права»</dd></div>
        <div><dt>Индивидуальный предприниматель</dt><dd>Яковлева Елена Валерьевна</dd></div>
        <div><dt>ИНН</dt><dd>550522106029</dd></div>
        <div><dt>ОГРНИП</dt><dd>324554300107072</dd></div>
        <div><dt>Адреса</dt><dd>г. Омск, ул. Ленина, д. 22, офис 207<br>г. Омск, ул. Тарская, д. 149, офис 103</dd></div>
        <div><dt>Телефон</dt><dd>+7 950 339-43-39</dd></div>
        <div><dt>Банк</dt><dd>ООО «Банк Точка»</dd></div>
        <div><dt>Расчётный счёт</dt><dd>40802810220000521213</dd></div>
        <div><dt>Корреспондентский счёт</dt><dd>30101810745374525104</dd></div>
        <div><dt>БИК</dt><dd>044525104</dd></div>
      </dl>
    </div>
    <div class="modal__foot">
      <button class="btn btn_soft btn_block" type="button" data-copy="#req-list">
        <svg class="icon" aria-hidden="true"><use href="#i-copy"/></svg>
        <span data-copy-label>Скопировать реквизиты</span>
      </button>
    </div>
  </div>
</dialog>
