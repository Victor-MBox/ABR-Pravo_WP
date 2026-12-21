<?php
/**
 * стили и скрипты
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function abr_enqueue_assets() {
	$uri = get_template_directory_uri() . '/assets';

	wp_enqueue_style( 'abr-style', $uri . '/css/style.css', array(), abr_asset_ver( 'css/style.css' ) );
	wp_enqueue_style( 'abr-home', $uri . '/css/home.css', array( 'abr-style' ), abr_asset_ver( 'css/home.css' ) );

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
			'assetsUrl' => $uri . '/',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'abr_enqueue_assets' );

// предзагрузка шрифта
function abr_preload_font() {
	echo '<link rel="preload" href="' . abr_asset( 'fonts/onest-cyrillic.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action( 'wp_head', 'abr_preload_font', 1 );
