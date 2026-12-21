<?php
/**
 * хелперы
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ссылка на файл из assets
function abr_asset( $path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $path, '/' ) );
}

// версия файла по дате правки
function abr_asset_ver( $path ) {
	$file = get_template_directory() . '/assets/' . ltrim( $path, '/' );

	return file_exists( $file ) ? filemtime( $file ) : null;
}
