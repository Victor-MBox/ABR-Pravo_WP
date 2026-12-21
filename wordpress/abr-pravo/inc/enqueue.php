<?php
/**
 * стили и скрипты
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function abr_enqueue_assets() {
	$uri = get_template_directory_uri() . '/assets';

	// css собирается из assets/scss
	wp_enqueue_style( 'abr-main', $uri . '/css/main.css', array(), abr_asset_ver( 'css/main.css' ) );

	wp_enqueue_script(
		'abr-main',
		$uri . '/js/main.js',
		array(),
		abr_asset_ver( 'js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// данные для js
	wp_localize_script(
		'abr-main',
		'abrData',
		array(
			'assetsUrl'  => $uri . '/',
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'abr_lead' ),
			'captchaKey' => abr_config( 'ABR_CAPTCHA_SITEKEY' ),
			'phone'      => abr_contact( 'phone' ),
			'phoneLink'  => abr_phone_link(),
			'metrikaId'  => abr_metrika_id(),
			'services'   => abr_services_data(),
			'letters'    => abr_letters_data(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'abr_enqueue_assets' );

// предзагрузка шрифта
function abr_preload_font() {
	echo '<link rel="preload" href="' . abr_asset( 'fonts/onest-cyrillic.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action( 'wp_head', 'abr_preload_font', 1 );
