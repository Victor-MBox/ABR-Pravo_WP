<?php
/**
 * настройки темы, меню
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function abr_setup() {
	// <title> отдаёт wp
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'script', 'style', 'search-form' ) );
	add_theme_support( 'post-thumbnails' );

	// скан письма на карточке
	add_image_size( 'abr-letter', 560, 9999 );

	register_nav_menus(
		array(
			'header' => 'Меню в шапке',
			'footer' => 'Меню в подвале',
		)
	);
}
add_action( 'after_setup_theme', 'abr_setup' );

// пункты по умолчанию, пока меню не назначено
function abr_default_menu() {
	return array(
		array( 'title' => 'Подход', 'url' => '#approach' ),
		array( 'title' => 'Услуги', 'url' => '#services' ),
		array( 'title' => 'Цены', 'url' => '#prices' ),
		array( 'title' => 'Отзывы', 'url' => '#reviews' ),
		array( 'title' => 'Вопросы', 'url' => '#faq' ),
		array( 'title' => 'Контакты', 'url' => '#contacts' ),
	);
}

// якорь: на главной как есть, с других страниц — ссылка на главную
function abr_anchor( $url ) {
	if ( 0 === strpos( $url, '#' ) && ! is_front_page() ) {
		return home_url( '/' ) . $url;
	}

	return $url;
}

/**
 * пункты меню по области
 * разметка своя (без ul/li), поэтому не wp_nav_menu
 */
function abr_menu_items( $location ) {
	$locations = get_nav_menu_locations();
	$menu      = empty( $locations[ $location ] ) ? array() : wp_get_nav_menu_items( $locations[ $location ] );
	$items     = array();

	if ( empty( $menu ) ) {
		$items = abr_default_menu();
	}

	foreach ( (array) $menu as $menu_item ) {
		$items[] = array(
			'title' => $menu_item->title,
			'url'   => $menu_item->url,
		);
	}

	foreach ( $items as $i => $item ) {
		$items[ $i ]['url'] = abr_anchor( $item['url'] );
	}

	return $items;
}
