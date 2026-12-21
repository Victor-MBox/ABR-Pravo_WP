<?php
/**
 * <head>: мета-теги, иконки, json-ld, метрика
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function abr_head_meta() {
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( '/' );
	$image = abr_asset( 'img/og.png' );
	?>
	<meta name="description" content="<?php echo esc_attr( abr_contact( 'meta_description' ) ); ?>">
	<meta name="theme-color" content="#EDEFED">
	<meta name="format-detection" content="telephone=no">
<?php if ( ! is_singular() ) : // у страниц canonical выводит сам wp ?>
	<link rel="canonical" href="<?php echo esc_url( $url ); ?>">
<?php endif; ?>

	<meta property="og:type" content="website">
	<meta property="og:locale" content="<?php echo esc_attr( get_locale() ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( abr_contact( 'og_description' ) ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
	<meta property="og:image" content="<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">
	<?php
}
add_action( 'wp_head', 'abr_head_meta', 1 );

// иконки темы, если в админке не задана иконка сайта
function abr_head_icons() {
	if ( has_site_icon() ) {
		return;
	}
	?>
	<link rel="icon" href="<?php echo abr_asset( 'img/favicon.ico' ); // phpcs:ignore ?>" sizes="32x32">
	<link rel="icon" href="<?php echo abr_asset( 'img/favicon.svg' ); // phpcs:ignore ?>" type="image/svg+xml">
	<link rel="apple-touch-icon" href="<?php echo abr_asset( 'img/apple-touch-icon.png' ); // phpcs:ignore ?>">
	<?php
}
add_action( 'wp_head', 'abr_head_icons', 2 );

// разметка организации для поисковиков
function abr_head_schema() {
	$addresses = array();

	foreach ( abr_addresses() as $address ) {
		$addresses[] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $address,
			'addressLocality' => abr_contact( 'city' ),
			'addressCountry'  => 'RU',
		);
	}

	$schema = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'LegalService',
		'name'          => get_bloginfo( 'name' ),
		'alternateName' => abr_contact( 'org_name' ),
		'url'           => home_url( '/' ),
		'image'         => get_template_directory_uri() . '/assets/img/og.png',
		'email'         => abr_contact( 'email' ),
		'description'   => abr_contact( 'meta_description' ),
		'telephone'     => '+' . preg_replace( '/\D/', '', abr_contact( 'phone' ) ),
		'priceRange'    => 'от 500 ₽',
		'areaServed'    => abr_contact( 'city' ),
		'address'       => $addresses,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}
add_action( 'wp_head', 'abr_head_schema', 20 );

// номер счётчика метрики, пусто — выкл. (локально)
function abr_metrika_id() {
	return (int) abr_config( 'ABR_METRIKA_ID' );
}

function abr_head_metrika() {
	$id = abr_metrika_id();

	if ( ! $id ) {
		return;
	}
	?>
	<script>
		(function(m,e,t,r,i,k,a){
			m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
			m[i].l=1*new Date();
			for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
			k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
		})(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=<?php echo (int) $id; ?>', 'ym');

		ym(<?php echo (int) $id; ?>, 'init', {ssr:true, webvisor:true, clickmap:true, referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
	</script>
	<?php
}
add_action( 'wp_head', 'abr_head_metrika', 30 );

// метрика без js
function abr_body_metrika() {
	$id = abr_metrika_id();

	if ( $id ) {
		echo '<noscript><div><img src="https://mc.yandex.ru/watch/' . (int) $id . '" style="position:absolute; left:-9999px;" alt=""></div></noscript>' . "\n";
	}
}
add_action( 'wp_body_open', 'abr_body_metrika' );
