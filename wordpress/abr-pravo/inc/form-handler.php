<?php
/**
 * заявки с формы: ajax, письмо, запись в админке
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// настройка из wp-config.php, нет константы — пусто
function abr_config( $name ) {
	return defined( $name ) ? (string) constant( $name ) : '';
}

// тип записи «Заявки»: только просмотр
function abr_register_lead_type() {
	register_post_type(
		'abr_lead',
		array(
			'labels'       => array(
				'name'          => 'Заявки',
				'singular_name' => 'Заявка',
				'edit_item'     => 'Заявка',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email-alt',
			'supports'     => array( 'title', 'editor' ),
			// руками заявки не создаём
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'abr_register_lead_type' );

// колонка «Письмо» в списке заявок
function abr_lead_columns( $columns ) {
	$columns['abr_mail'] = 'Письмо';

	return $columns;
}
add_filter( 'manage_abr_lead_posts_columns', 'abr_lead_columns' );

function abr_lead_column( $column, $post_id ) {
	if ( 'abr_mail' === $column ) {
		echo get_post_meta( $post_id, 'abr_mail_sent', true ) ? 'отправлено' : 'не ушло';
	}
}
add_action( 'manage_abr_lead_posts_custom_column', 'abr_lead_column', 10, 2 );

// smtp вместо mail() хостинга
function abr_smtp( $phpmailer ) {
	$host = abr_config( 'ABR_SMTP_HOST' );

	if ( ! $host ) {
		return;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host = $host;
	$phpmailer->Port = (int) abr_config( 'ABR_SMTP_PORT' );

	if ( abr_config( 'ABR_SMTP_USER' ) ) {
		$phpmailer->SMTPAuth = true;
		$phpmailer->Username = abr_config( 'ABR_SMTP_USER' );
		$phpmailer->Password = abr_config( 'ABR_SMTP_PASS' );
	}

	// ssl — 465, tls — 587, пусто — без шифрования (локально)
	$phpmailer->SMTPSecure = abr_config( 'ABR_SMTP_SECURE' );

	if ( ! $phpmailer->SMTPSecure ) {
		$phpmailer->SMTPAutoTLS = false;
	}
}
add_action( 'phpmailer_init', 'abr_smtp' );

// отправитель — ящик, с которого шлём
function abr_mail_from( $from ) {
	$custom = abr_config( 'ABR_MAIL_FROM' );

	return $custom ? $custom : $from;
}
add_filter( 'wp_mail_from', 'abr_mail_from' );

function abr_mail_from_name() {
	return 'Сайт ' . get_bloginfo( 'name' );
}
add_filter( 'wp_mail_from_name', 'abr_mail_from_name' );

// причина ошибки отправки — в лог
function abr_mail_failed( $error ) {
	error_log( 'abr mail: ' . $error->get_error_message() );
}
add_action( 'wp_mail_failed', 'abr_mail_failed' );

/**
 * проверка токена smartcaptcha
 * сервис недоступен — пропускаем, чтобы не терять заявки
 */
function abr_captcha_ok( $token ) {
	$secret = abr_config( 'ABR_CAPTCHA_SECRET' );

	if ( ! $secret ) {
		return true;
	}

	if ( ! $token ) {
		return false;
	}

	$response = wp_remote_post(
		'https://smartcaptcha.cloud.yandex.ru/validate',
		array(
			'timeout' => 4,
			'body'    => array(
				'secret' => $secret,
				'token'  => $token,
				'ip'     => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return true;
	}

	$result = json_decode( wp_remote_retrieve_body( $response ), true );

	return ! is_array( $result ) || 'ok' === ( isset( $result['status'] ) ? $result['status'] : '' );
}

// поле формы: очистка и обрезка
function abr_post_field( $key, $max, $multiline = false ) {
	if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return '';
	}

	$value = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$value = $multiline ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );

	return mb_substr( $value, 0, $max );
}

function abr_handle_lead() {
	if ( ! check_ajax_referer( 'abr_lead', 'nonce', false ) ) {
		wp_send_json_error( null, 403 );
	}

	// honeypot: бот заполнил скрытое поле
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success();
	}

	if ( ! abr_captcha_ok( abr_post_field( 'smart-token', 4096 ) ) ) {
		wp_send_json_error( null, 403 );
	}

	$name    = abr_post_field( 'name', 120 );
	$phone   = abr_post_field( 'phone', 40 );
	$client  = abr_post_field( 'client', 40 );
	$topic   = abr_post_field( 'topic', 160 );
	$message = abr_post_field( 'message', 3000, true );

	// телефон — 11 цифр
	if ( ! $name || 11 !== strlen( preg_replace( '/\D/', '', $phone ) ) || empty( $_POST['consent'] ) ) {
		wp_send_json_error( null, 422 );
	}

	$lines = array(
		'Новая заявка с сайта ' . get_bloginfo( 'name' ),
		'',
		'Имя: ' . $name,
		'Телефон: ' . $phone,
		'Клиент: ' . ( $client ? $client : '—' ),
	);

	if ( $topic ) {
		$lines[] = 'Тема: ' . $topic;
	}

	if ( $message ) {
		$lines[] = "Вопрос:\n" . $message;
	}

	$lines[] = '';
	$lines[] = 'Согласие на обработку персональных данных: получено';
	$lines[] = 'Дата: ' . wp_date( 'd.m.Y H:i' );

	$text = implode( "\n", $lines );

	// сначала сохраняем, потом шлём: заявка не потеряется
	$lead_id = wp_insert_post(
		array(
			'post_type'    => 'abr_lead',
			'post_status'  => 'publish',
			'post_title'   => $name . ', ' . $phone,
			'post_content' => $text,
		)
	);

	$to = abr_config( 'ABR_LEAD_TO' );
	$to = $to ? array_map( 'trim', explode( ',', $to ) ) : get_option( 'admin_email' );

	$sent = wp_mail( $to, 'Заявка с сайта: ' . $name, $text );

	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		update_post_meta( $lead_id, 'abr_mail_sent', $sent ? 1 : 0 );
	}

	if ( ! $sent ) {
		wp_send_json_error( null, 500 );
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_abr_lead', 'abr_handle_lead' );
add_action( 'wp_ajax_nopriv_abr_lead', 'abr_handle_lead' );
