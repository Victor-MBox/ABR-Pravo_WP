<?php
/**
 * контакты, реквизиты и описания в настройщике
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// поля: ключ => подпись, значение по умолчанию
function abr_contact_fields() {
	return array(
		'contacts'   => array(
			'title'  => 'Контакты',
			'fields' => array(
				'phone'     => array( 'Телефон', '+7 950 339-43-39' ),
				'email'     => array( 'Почта', 'abrpravo55@mail.ru' ),
				'city'      => array( 'Город', 'Омск' ),
				'address_1' => array( 'Адрес, офис 1', 'ул. Ленина, 22, офис 207' ),
				'address_2' => array( 'Адрес, офис 2', 'ул. Тарская, 149, офис 103' ),
				'max_url'   => array( 'Ссылка на чат в MAX', 'https://max.ru/u/f9LHodD0cOIgAVQZHSA53cZ9kp2OtnRfDQL-Y5lqoQ6ET_51ZX9UUg5AYEI' ),
			),
		),
		'seo'        => array(
			'title'  => 'Описание для поиска',
			'fields' => array(
				'meta_description' => array( 'Описание (description)', 'Юридическая помощь частным лицам и компаниям в Омске: консультации от 500 ₽, договоры, иски, ведение дел в судах всех инстанций. Два офиса: ул. Ленина, 22 и ул. Тарская, 149.' ),
				'og_description'   => array( 'Описание для превью ссылки', 'Вы всегда знаете, на каком этапе ваше дело. Консультации от 500 ₽, суды всех инстанций, два офиса в Омске.' ),
			),
		),
		'requisites' => array(
			'title'  => 'Реквизиты',
			'fields' => array(
				'org_name' => array( 'Наименование', 'Юридический центр «АБР-Права»' ),
				'owner'    => array( 'Индивидуальный предприниматель', 'Яковлева Елена Валерьевна' ),
				'inn'      => array( 'ИНН', '550522106029' ),
				'ogrnip'   => array( 'ОГРНИП', '324554300107072' ),
				'bank'     => array( 'Банк', 'ООО «Банк Точка»' ),
				'rs'       => array( 'Расчётный счёт', '40802810220000521213' ),
				'ks'       => array( 'Корреспондентский счёт', '30101810745374525104' ),
				'bik'      => array( 'БИК', '044525104' ),
			),
		),
	);
}

function abr_customize_register( $wp_customize ) {
	foreach ( abr_contact_fields() as $section => $data ) {
		$wp_customize->add_section(
			'abr_' . $section,
			array(
				'title'    => $data['title'],
				'priority' => 30,
			)
		);

		foreach ( $data['fields'] as $key => $field ) {
			$wp_customize->add_setting(
				'abr_' . $key,
				array(
					'default'           => $field[1],
					'sanitize_callback' => 'max_url' === $key ? 'esc_url_raw' : 'sanitize_text_field',
				)
			);

			$wp_customize->add_control(
				'abr_' . $key,
				array(
					'label'   => $field[0],
					'section' => 'abr_' . $section,
					'type'    => 'max_url' === $key ? 'url' : 'text',
				)
			);
		}
	}

	// страница согласия; политика — в «Настройки → Приватность»
	$wp_customize->add_section(
		'abr_docs',
		array(
			'title'    => 'Документы',
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'abr_consent_page',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$wp_customize->add_control(
		'abr_consent_page',
		array(
			'label'   => 'Согласие на обработку данных',
			'section' => 'abr_docs',
			'type'    => 'dropdown-pages',
		)
	);
}
add_action( 'customize_register', 'abr_customize_register' );

// страница документа: privacy или consent
function abr_doc_page( $name ) {
	$id = 'privacy' === $name
		? (int) get_option( 'wp_page_for_privacy_policy' )
		: (int) get_theme_mod( 'abr_consent_page' );

	$page = $id ? get_post( $id ) : null;

	return $page && 'publish' === $page->post_status ? $page : null;
}

// ссылка на документ, для открытия без js
function abr_doc_url( $name ) {
	$page = abr_doc_page( $name );

	return $page ? get_permalink( $page ) : '#';
}

// значение настройки по ключу
function abr_contact( $key ) {
	foreach ( abr_contact_fields() as $data ) {
		if ( isset( $data['fields'][ $key ] ) ) {
			return get_theme_mod( 'abr_' . $key, $data['fields'][ $key ][1] );
		}
	}

	return '';
}

// телефон для вывода, не переносится
function abr_phone_html() {
	return str_replace( ' ', '&nbsp;', esc_html( abr_contact( 'phone' ) ) );
}

// tel: только цифры
function abr_phone_link() {
	return 'tel:+' . preg_replace( '/\D/', '', abr_contact( 'phone' ) );
}

// адреса офисов, пустые пропускаем
function abr_addresses() {
	return array_filter( array( abr_contact( 'address_1' ), abr_contact( 'address_2' ) ) );
}
