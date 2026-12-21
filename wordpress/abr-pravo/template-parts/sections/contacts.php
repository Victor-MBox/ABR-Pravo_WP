<?php
/**
 * контакты и форма
 */
?>
<section class="section section_contacts" id="contacts" aria-labelledby="contacts-title">
  <div class="container contacts">
    <div class="card contact-card" data-reveal>
      <div>
        <span class="eyebrow eyebrow_num"><b>08</b>Контакты</span>
        <h2 class="h2" id="contacts-title"><?php echo abr_home_text( 'contacts_title' ); ?></h2>
      </div>
      <a class="big-phone" href="<?php echo esc_attr( abr_phone_link() ); ?>"><?php echo abr_phone_html(); ?></a>
      <div class="offices">
        <?php foreach ( abr_addresses() as $abr_address ) : ?>
          <?php $abr_full = abr_contact( 'city' ) . ', ' . $abr_address; ?>
          <div class="office">
            <span class="office__icon"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg></span>
            <div class="office__body">
              <b>г. <?php echo esc_html( $abr_full ); ?></b>
              <div class="office__links">
                <a class="pill-link" href="<?php echo esc_url( 'https://yandex.ru/maps/?text=' . rawurlencode( $abr_full ) ); ?>" target="_blank" rel="noopener">Яндекс Карты <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
                <a class="pill-link" href="<?php echo esc_url( 'https://2gis.ru/search/' . rawurlencode( $abr_full ) ); ?>" target="_blank" rel="noopener">2ГИС <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="req-teaser">
        <div><b>Для компаний</b><span>Реквизиты для договора и&nbsp;оплаты</span></div>
        <button class="btn btn_soft btn_sm" type="button" data-open="requisites">Открыть реквизиты</button>
      </div>
      <p class="contact-note">Чтобы вас точно приняли, позвоните заранее и&nbsp;договоритесь о&nbsp;времени.</p>
    </div>

    <div class="card form-card" data-reveal style="--d:100">
      <div class="form-card__head">
        <h3>Записаться на консультацию</h3>
        <p>Оставьте телефон, и&nbsp;мы перезвоним, чтобы договориться о&nbsp;времени.</p>
      </div>
      <div class="form-wrap">
        <?php get_template_part( 'template-parts/form', null, array( 'prefix' => 'c' ) ); ?>
        <div class="success" hidden>
          <span class="success__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
          <h4>Заявка отправлена</h4>
          <p>Перезвоним, чтобы договориться о&nbsp;времени консультации. Если вопрос срочный, позвоните: <a href="<?php echo esc_attr( abr_phone_link() ); ?>" class="nowrap"><?php echo abr_phone_html(); ?></a></p>
          <button class="btn btn_soft" type="button" data-reset-form>Отправить ещё одну</button>
        </div>
      </div>
    </div>
  </div>
</section>
