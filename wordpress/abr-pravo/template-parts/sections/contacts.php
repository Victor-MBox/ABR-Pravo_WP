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
        <h2 class="h2" id="contacts-title">Приходите или позвоните</h2>
      </div>
      <a class="big-phone" href="tel:+79503394339">+7&nbsp;950&nbsp;339-43-39</a>
      <div class="offices">
        <div class="office">
          <span class="office__icon"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg></span>
          <div class="office__body">
            <b>г. Омск, ул.&nbsp;Ленина, д.&nbsp;22, офис&nbsp;207</b>
            <div class="office__links">
              <a class="pill-link" href="https://yandex.ru/maps/?text=%D0%9E%D0%BC%D1%81%D0%BA%2C%20%D1%83%D0%BB%D0%B8%D1%86%D0%B0%20%D0%9B%D0%B5%D0%BD%D0%B8%D0%BD%D0%B0%2C%2022" target="_blank" rel="noopener">Яндекс Карты <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
              <a class="pill-link" href="https://2gis.ru/omsk/search/%D0%9B%D0%B5%D0%BD%D0%B8%D0%BD%D0%B0%2022" target="_blank" rel="noopener">2ГИС <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
            </div>
          </div>
        </div>
        <div class="office">
          <span class="office__icon"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg></span>
          <div class="office__body">
            <b>г. Омск, ул.&nbsp;Тарская, д.&nbsp;149, офис&nbsp;103</b>
            <div class="office__links">
              <a class="pill-link" href="https://yandex.ru/maps/?text=%D0%9E%D0%BC%D1%81%D0%BA%2C%20%D1%83%D0%BB%D0%B8%D1%86%D0%B0%20%D0%A2%D0%B0%D1%80%D1%81%D0%BA%D0%B0%D1%8F%2C%20149" target="_blank" rel="noopener">Яндекс Карты <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
              <a class="pill-link" href="https://2gis.ru/omsk/search/%D0%A2%D0%B0%D1%80%D1%81%D0%BA%D0%B0%D1%8F%20149" target="_blank" rel="noopener">2ГИС <svg class="icon" aria-hidden="true"><use href="#i-arrow-ur"/></svg></a>
            </div>
          </div>
        </div>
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
          <p>Перезвоним, чтобы договориться о&nbsp;времени консультации. Если вопрос срочный, позвоните: <a href="tel:+79503394339" class="nowrap">+7&nbsp;950&nbsp;339-43-39</a></p>
          <button class="btn btn_soft" type="button" data-reset-form>Отправить ещё одну</button>
        </div>
      </div>
    </div>
  </div>
</section>
