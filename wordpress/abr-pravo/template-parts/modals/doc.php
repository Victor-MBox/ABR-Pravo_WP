<?php
/**
 * окно с текстом страницы: политика, согласие
 */

$abr_name = $args['name'];
$abr_page = abr_doc_page( $abr_name );

if ( ! $abr_page ) {
	return;
}
?>
<dialog class="modal modal_doc" id="modal-<?php echo esc_attr( $abr_name ); ?>" aria-labelledby="modal-<?php echo esc_attr( $abr_name ); ?>-title">
  <div class="modal__inner">
    <div class="modal__head">
      <h2 id="modal-<?php echo esc_attr( $abr_name ); ?>-title"><?php echo esc_html( get_the_title( $abr_page ) ); ?></h2>
      <button class="icon-btn" type="button" data-close aria-label="Закрыть"><svg class="icon" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="modal__body doc">
      <?php echo apply_filters( 'the_content', $abr_page->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </div>
  </div>
</dialog>
