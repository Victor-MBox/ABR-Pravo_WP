<?php
/**
 * шапка
 */
?>
<!doctype html>
<html <?php language_attributes(); ?> data-aud="fiz">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<div class="ambient" aria-hidden="true"><span></span><span></span><span></span></div>

<?php get_template_part( 'template-parts/sprite' ); ?>

<a class="skip-link" href="#main">Перейти к содержанию</a>

<header class="header" id="header">
  <div class="container">
    <div class="header__bar">
      <a class="logo" href="<?php echo esc_url( abr_anchor( '#top' ) ); ?>" aria-label="АБР Право, на главную">
        <span class="logo__mark" aria-hidden="true"></span>
        <span class="logo__text">АБР Право</span>
      </a>
      <nav class="nav" aria-label="Основное меню">
        <?php foreach ( abr_menu_items( 'header' ) as $item ) : ?>
          <a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
        <?php endforeach; ?>
      </nav>
      <div class="header__actions">
        <a class="header__phone" href="<?php echo esc_attr( abr_phone_link() ); ?>">
          <svg class="icon" aria-hidden="true"><use href="#i-phone"/></svg>
          <span class="header__phone-text"><?php echo abr_phone_html(); ?></span>
        </a>
        <button class="btn btn_primary btn_sm header__cta" type="button" data-open="form">Записаться</button>
        <button class="burger" type="button" data-open="menu" aria-label="Открыть меню">
          <svg class="icon" aria-hidden="true"><use href="#i-menu"/></svg>
        </button>
      </div>
    </div>
  </div>
</header>
