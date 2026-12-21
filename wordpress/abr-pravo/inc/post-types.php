<?php
/**
 * типы записей: услуги, вопросы, письма, прайс
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function abr_register_post_types() {
	// отдельных страниц нет, только вывод на главной
	$common = array(
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'has_archive'  => false,
		'rewrite'      => false,
	);

	register_post_type(
		'abr_service',
		array_merge(
			$common,
			array(
				'labels'    => array(
					'name'          => 'Услуги',
					'singular_name' => 'Услуга',
					'add_new_item'  => 'Добавить услугу',
					'edit_item'     => 'Изменить услугу',
				),
				'menu_icon' => 'dashicons-portfolio',
				// миниатюра — фото широкой карточки
				'supports'  => array( 'title', 'thumbnail', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'abr_faq',
		array_merge(
			$common,
			array(
				'labels'    => array(
					'name'          => 'Вопросы',
					'singular_name' => 'Вопрос',
					'add_new_item'  => 'Добавить вопрос',
					'edit_item'     => 'Изменить вопрос',
				),
				'menu_icon' => 'dashicons-editor-help',
				'supports'  => array( 'title', 'editor', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'abr_letter',
		array_merge(
			$common,
			array(
				'labels'    => array(
					'name'          => 'Письма',
					'singular_name' => 'Письмо',
					'add_new_item'  => 'Добавить письмо',
					'edit_item'     => 'Изменить письмо',
				),
				'menu_icon' => 'dashicons-awards',
				'supports'  => array( 'title', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'abr_price',
		array_merge(
			$common,
			array(
				'labels'    => array(
					'name'          => 'Прайс',
					'singular_name' => 'Строка прайса',
					'add_new_item'  => 'Добавить строку',
					'edit_item'     => 'Изменить строку',
				),
				'menu_icon' => 'dashicons-money-alt',
				'supports'  => array( 'title', 'page-attributes' ),
			)
		)
	);
}
add_action( 'init', 'abr_register_post_types' );

// записи типа по порядку из админки
function abr_get_posts( $post_type ) {
	return get_posts(
		array(
			'post_type'   => $post_type,
			'numberposts' => -1,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);
}

// группы прайса, ключи те же, что в поле acf
function abr_price_groups() {
	return array(
		'consult' => 'Консультации',
		'docs'    => 'Документы',
		'court'   => 'Представительство в суде',
		'other'   => 'Другое',
	);
}

// прайс по группам: ключ группы => записи
function abr_prices_by_group() {
	$groups = array();

	foreach ( abr_get_posts( 'abr_price' ) as $price ) {
		$groups[ abr_field( 'group', $price->ID ) ][] = $price;
	}

	return $groups;
}

// строка цены: «название ; физлицам ; бизнесу»
function abr_price_row( $line ) {
	$cols = array_map( 'trim', explode( ';', $line ) );

	return array_pad( $cols, 3, '' );
}

// услуги для окна (js)
function abr_services_data() {
	$data = array();

	foreach ( abr_get_posts( 'abr_service' ) as $service ) {
		$id = $service->ID;

		$data[ $id ] = array(
			'icon'     => abr_field( 'icon', $id ),
			'title'    => get_the_title( $service ),
			'lead'     => abr_field( 'lead', $id ),
			'includes' => abr_lines( abr_field( 'includes', $id ) ),
			'prices'   => array_map( 'abr_price_row', abr_lines( abr_field( 'prices', $id ) ) ),
		);
	}

	return $data;
}

// письма для окна (js)
function abr_letters_data() {
	$data = array();

	foreach ( abr_get_posts( 'abr_letter' ) as $letter ) {
		$id = $letter->ID;

		$data[ $id ] = array(
			'company' => get_the_title( $letter ),
			'tag'     => abr_field( 'tag', $id ),
			'meta'    => abr_field( 'meta', $id ),
			'quotes'  => abr_lines( abr_field( 'quotes', $id ) ),
			'sign'    => abr_field( 'sign', $id ),
			'img'     => wp_get_attachment_image_url( (int) abr_field( 'scan', $id ), 'full' ),
			'pdf'     => wp_get_attachment_url( (int) abr_field( 'pdf', $id ) ),
		);
	}

	return $data;
}
