<?php
/**
 * главная
 */

get_header();
?>

<main id="main">
	<?php
	$abr_sections = array( 'hero', 'trust', 'approach', 'services', 'process', 'prices', 'lawyer', 'reviews', 'faq', 'cta', 'contacts' );

	foreach ( $abr_sections as $abr_section ) {
		get_template_part( 'template-parts/sections/' . $abr_section );
	}
	?>
</main>

<?php
get_footer();
