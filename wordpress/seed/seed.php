<?php
/**
 * начальное наполнение: услуги, вопросы, письма, прайс, главная, страницы документов
 * типы, где записи уже есть, пропускаются
 * запуск: docker compose run --rm cli wp eval-file /seed/seed.php
 */

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'нужен плагин ACF' );
}

$data = json_decode( file_get_contents( __DIR__ . '/data.json' ), true );

// файл в медиатеку, вернёт id вложения
function abr_seed_file( $file, $post_id ) {
	$tmp = wp_tempnam( $file );
	copy( __DIR__ . '/files/' . $file, $tmp );

	$id = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		$post_id
	);

	return is_wp_error( $id ) ? 0 : $id;
}

// в типе уже есть записи
function abr_seed_done( $type ) {
	return (bool) get_posts(
		array(
			'post_type'   => 'abr_' . $type,
			'numberposts' => 1,
		)
	);
}

// запись + поля acf, ключи вида field_abr_{группа}_{поле}
function abr_seed_post( $type, $title, $order, $fields = array(), $content = '' ) {
	$id = wp_insert_post(
		array(
			'post_type'    => 'abr_' . $type,
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $content,
			'menu_order'   => $order,
		)
	);

	foreach ( $fields as $name => $value ) {
		update_field( 'field_abr_' . $type . '_' . $name, $value, $id );
	}

	return $id;
}

foreach ( abr_seed_done( 'service' ) ? array() : $data['services'] as $i => $item ) {
	$id = abr_seed_post(
		'service',
		$item['title'],
		$i,
		array(
			'icon'      => $item['icon'],
			'card_text' => $item['card_text'],
			'price_fiz' => $item['price_fiz'],
			'price_yur' => $item['price_yur'],
			'lead'      => $item['lead'],
			'includes'  => implode( "\n", $item['includes'] ),
			'prices'    => implode( "\n", $item['prices'] ),
		)
	);

	if ( $item['photo'] ) {
		set_post_thumbnail( $id, abr_seed_file( $item['photo'], $id ) );
	}
}

foreach ( abr_seed_done( 'faq' ) ? array() : $data['faq'] as $i => $item ) {
	abr_seed_post( 'faq', $item['question'], $i, array(), $item['answer'] );
}

foreach ( abr_seed_done( 'letter' ) ? array() : $data['letters'] as $i => $item ) {
	$id = abr_seed_post(
		'letter',
		$item['company'],
		$i,
		array(
			'tag'    => $item['tag'],
			'place'  => $item['place'],
			'meta'   => $item['meta'],
			'quote'  => $item['quote'],
			'quotes' => implode( "\n", $item['quotes'] ),
			'sign'   => $item['sign'],
		)
	);

	update_field( 'field_abr_letter_scan', abr_seed_file( 'letters/' . $item['scan'], $id ), $id );
	update_field( 'field_abr_letter_pdf', abr_seed_file( 'docs/' . $item['pdf'], $id ), $id );
}

foreach ( abr_seed_done( 'price' ) ? array() : $data['prices'] as $i => $item ) {
	abr_seed_post(
		'price',
		$item['title'],
		$i,
		array(
			'group'      => $item['group'],
			'note'       => $item['note'],
			'price_fiz'  => $item['price_fiz'],
			'price_yur'  => $item['price_yur'],
			'hero_title' => $item['hero_title'],
		)
	);
}

// главная: статическая страница с полями секций
if ( ! get_option( 'page_on_front' ) ) {
	$home_id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_name'   => 'home',
			'post_title'  => 'Главная',
		)
	);

	foreach ( $data['home'] as $name => $value ) {
		update_field( 'field_abr_home_' . $name, $value, $home_id );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
}

// фото главной в медиатеку, заполненные поля не трогаем
$home_id = (int) get_option( 'page_on_front' );

foreach ( $data['home_photos'] as $name => $photo ) {
	if ( get_field( $name, $home_id ) ) {
		continue;
	}

	$image_id = abr_seed_file( 'photos/' . $photo['file'], $home_id );

	update_post_meta( $image_id, '_wp_attachment_image_alt', $photo['alt'] );
	update_field( 'field_abr_home_' . $name, $image_id, $home_id );
}

// страницы документов, текст из files/pages
$pages = array(
	'privacy' => 'Политика конфиденциальности',
	'consent' => 'Согласие на обработку персональных данных',
);

foreach ( $pages as $slug => $title ) {
	if ( get_page_by_path( $slug ) ) {
		continue;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => file_get_contents( __DIR__ . '/files/pages/' . $slug . '.html' ),
		)
	);

	if ( 'privacy' === $slug ) {
		update_option( 'wp_page_for_privacy_policy', $id );
	} else {
		set_theme_mod( 'abr_consent_page', $id );
	}
}

WP_CLI::success( 'готово' );
