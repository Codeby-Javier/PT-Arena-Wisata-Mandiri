<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function fc_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh-consultant' ),
			'footer'  => __( 'Menu Footer', 'fresh-consultant' ),
		)
	);

	add_image_size( 'fc-card', 400, 400, true );
	add_image_size( 'fc-wide', 1200, 800, true );
}
add_action( 'after_setup_theme', 'fc_setup' );

/**
 * Content width.
 */
function fc_content_width() {
	$GLOBALS['content_width'] = 1240;
}
add_action( 'after_setup_theme', 'fc_content_width', 0 );

/**
 * Excerpt tuning for article cards.
 *
 * @param int $length Default length.
 * @return int
 */
function fc_excerpt_length( $length ) {
	return 22;
}
add_filter( 'excerpt_length', 'fc_excerpt_length' );

/**
 * Replace the default excerpt ellipsis.
 *
 * @return string
 */
function fc_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'fc_excerpt_more' );

/**
 * Keep the archive title clean on the training catalogue.
 *
 * @param string $title Archive title.
 * @return string
 */
function fc_archive_title( $title ) {
	if ( is_post_type_archive( 'pelatihan' ) ) {
		return __( 'Pelatihan', 'fresh-consultant' );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'fc_archive_title' );

/**
 * Body classes that drive layout rules.
 *
 * @param array $classes Body classes.
 * @return array
 */
function fc_body_classes( $classes ) {
	if ( is_front_page() || is_post_type_archive( 'pelatihan' ) ) {
		$classes[] = 'has-overlay-header';
	}
	if ( is_page_template( 'page-templates/pendaftaran.php' ) ) {
		$classes[] = 'is-wizard';
	}
	return $classes;
}
add_filter( 'body_class', 'fc_body_classes' );
