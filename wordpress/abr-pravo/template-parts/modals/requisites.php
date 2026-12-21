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
        <div><dt>Наименование</dt><dd><?php echo esc_html( abr_contact( 'org_name' ) ); ?></dd></div>
        <div><dt>Индивидуальный предприниматель</dt><dd><?php echo esc_html( abr_contact( 'owner' ) ); ?></dd></div>
        <div><dt>ИНН</dt><dd><?php echo esc_html( abr_contact( 'inn' ) ); ?></dd></div>
        <div><dt>ОГРНИП</dt><dd><?php echo esc_html( abr_contact( 'ogrnip' ) ); ?></dd></div>
        <div>
          <dt>Адреса</dt>
          <dd>
            <?php foreach ( abr_addresses() as $abr_address ) : ?>
              г. <?php echo esc_html( abr_contact( 'city' ) . ', ' . $abr_address ); ?><br>
            <?php endforeach; ?>
          </dd>
        </div>
        <div><dt>Телефон</dt><dd><?php echo esc_html( abr_contact( 'phone' ) ); ?></dd></div>
        <div><dt>Банк</dt><dd><?php echo esc_html( abr_contact( 'bank' ) ); ?></dd></div>
        <div><dt>Расчётный счёт</dt><dd><?php echo esc_html( abr_contact( 'rs' ) ); ?></dd></div>
        <div><dt>Корреспондентский счёт</dt><dd><?php echo esc_html( abr_contact( 'ks' ) ); ?></dd></div>
        <div><dt>БИК</dt><dd><?php echo esc_html( abr_contact( 'bik' ) ); ?></dd></div>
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
