<?php
/**
 * письмо, заполняет js
 */
?>
<dialog class="modal modal_wide" id="modal-letter" aria-labelledby="ml-title">
  <div class="modal__inner">
    <div class="modal__head">
      <div>
        <span class="tag" data-ml-tag></span>
        <h2 id="ml-title" data-ml-title>Письмо</h2>
        <p class="modal__sub" data-ml-meta></p>
      </div>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body letter">
      <div class="letter__text">
        <div class="letter__quotes" data-ml-quotes></div>
        <p class="letter__sign" data-ml-sign></p>
        <a class="btn btn_soft" data-ml-pdf href="#" target="_blank" rel="noopener">
          <svg class="icon" aria-hidden="true"><use href="#i-file"/></svg>
          Открыть оригинал (PDF)
        </a>
      </div>
      <figure class="letter__scan">
        <img data-ml-img src="" alt="" width="1200" height="1697" decoding="async">
      </figure>
    </div>
  </div>
</dialog>
