<?php
/**
 * форма заявки
 * $args['prefix'] — префикс id полей, форм на странице две
 */

$prefix = isset( $args['prefix'] ) ? $args['prefix'] : 'f';
?>
<form class="form" data-form novalidate>
  <input type="hidden" name="topic" value="">
  <div class="field">
    <label for="<?php echo esc_attr( $prefix ); ?>-name">Как к&nbsp;вам обращаться</label>
    <input class="input" id="<?php echo esc_attr( $prefix ); ?>-name" name="name" type="text" autocomplete="name" placeholder="Имя" required>
    <span class="field__err" hidden>Напишите, как к&nbsp;вам обращаться</span>
  </div>
  <div class="field">
    <label for="<?php echo esc_attr( $prefix ); ?>-phone">Телефон</label>
    <input class="input" id="<?php echo esc_attr( $prefix ); ?>-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required data-phone>
    <span class="field__err" hidden>Проверьте номер: нужно 10&nbsp;цифр после +7</span>
  </div>
  <fieldset class="field">
    <legend>Вы обращаетесь как</legend>
    <div class="radios">
      <label><input type="radio" name="client" value="Частное лицо" id="<?php echo esc_attr( $prefix ); ?>-client-fiz" checked data-client="fiz"><span>Частное лицо</span></label>
      <label><input type="radio" name="client" value="Компания" id="<?php echo esc_attr( $prefix ); ?>-client-yur" data-client="yur"><span>Компания</span></label>
    </div>
  </fieldset>
  <div class="field">
    <label for="<?php echo esc_attr( $prefix ); ?>-msg">Кратко о&nbsp;вопросе <span class="opt">необязательно</span></label>
    <textarea class="input" id="<?php echo esc_attr( $prefix ); ?>-msg" name="message" rows="3" placeholder="Например: не&nbsp;вернули долг по&nbsp;договору подряда"></textarea>
  </div>
  <label class="check" for="<?php echo esc_attr( $prefix ); ?>-consent">
    <input type="checkbox" id="<?php echo esc_attr( $prefix ); ?>-consent" name="consent" value="1" required>
    <span>Даю <a href="<?php echo esc_url( abr_doc_url( 'consent' ) ); ?>" class="link" data-open="consent" data-stack>согласие на&nbsp;обработку персональных данных</a> и&nbsp;принимаю <a href="<?php echo esc_url( abr_doc_url( 'privacy' ) ); ?>" class="link" data-open="privacy" data-stack>политику конфиденциальности</a></span>
  </label>
  <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
  <p class="form__error" role="alert" hidden></p>
  <button class="btn btn_primary btn_block" type="submit">
    <span class="btn__label">Отправить заявку</span>
    <span class="spinner" aria-hidden="true"></span>
  </button>
</form>
