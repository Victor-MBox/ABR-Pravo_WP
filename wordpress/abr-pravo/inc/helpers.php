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

// поле acf, без плагина — обычная мета
function abr_field( $name, $post_id = 0 ) {
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, $post_id ? $post_id : false );
	}

	return get_post_meta( $post_id ? $post_id : get_the_ID(), $name, true );
}

// текст из textarea в массив строк
function abr_lines( $text ) {
	$lines = preg_split( '/\R/u', (string) $text );

	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

// цена: неразрывные пробелы, после | — мелкая подпись
function abr_price_html( $price ) {
	$parts = explode( '|', (string) $price, 2 );
	$html  = str_replace( ' ', '&nbsp;', esc_html( trim( $parts[0] ) ) );

	if ( ! empty( $parts[1] ) ) {
		$html .= ' <small>' . str_replace( ' ', '&nbsp;', esc_html( trim( $parts[1] ) ) ) . '</small>';
	}

	return $html;
}
