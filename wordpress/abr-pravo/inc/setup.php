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

/**
 * пункты меню по области
 * разметка своя (без ul/li), поэтому не wp_nav_menu
 */
function abr_menu_items( $location ) {
	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return abr_default_menu();
	}

	$menu = wp_get_nav_menu_items( $locations[ $location ] );

	if ( empty( $menu ) ) {
		return abr_default_menu();
	}

	$items = array();

	foreach ( $menu as $menu_item ) {
		$items[] = array(
			'title' => $menu_item->title,
			'url'   => $menu_item->url,
		);
	}

	return $items;
}
