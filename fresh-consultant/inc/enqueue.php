<?php
/**
 * Styles and scripts.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache busting helper.
 *
 * @param string $relative Path relative to the theme root.
 * @return string
 */
function fc_asset_version( $relative ) {
	$path = FC_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : FC_VERSION;
}

/**
 * Front end assets.
 */
function fc_enqueue_assets() {
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	$styles = array( 'base', 'layout', 'pages' );
	foreach ( $styles as $handle ) {
		wp_enqueue_style(
			'fc-' . $handle,
			FC_URI . '/assets/css/' . $handle . '.css',
			array( 'fc-fonts' ),
			fc_asset_version( 'assets/css/' . $handle . '.css' )
		);
	}

	wp_enqueue_script(
		'fc-main',
		FC_URI . '/assets/js/main.js',
		array(),
		fc_asset_version( 'assets/js/main.js' ),
		true
	);
	wp_script_add_data( 'fc-main', 'strategy', 'defer' );

	$data = array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'fc_nonce' ),
		'homeUrl' => home_url( '/' ),
		'strings' => array(
			'sending'  => __( 'Mengirim...', 'fresh-consultant' ),
			'success'  => __( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda.', 'fresh-consultant' ),
			'error'    => __( 'Pendaftaran gagal dikirim. Silakan coba lagi.', 'fresh-consultant' ),
			'required' => __( 'Wajib diisi.', 'fresh-consultant' ),
			'email'    => __( 'Format email tidak valid.', 'fresh-consultant' ),
			'phone'    => __( 'Nomor HP tidak valid.', 'fresh-consultant' ),
			'number'   => __( 'Jumlah peserta harus antara 1 dan 999.', 'fresh-consultant' ),
			'consent'  => __( 'Centang persetujuan untuk melanjutkan.', 'fresh-consultant' ),
			'loading'  => __( 'Memuat...', 'fresh-consultant' ),
			'empty'    => __( 'Belum ada pelatihan yang cocok dengan filter Anda.', 'fresh-consultant' ),
		),
	);

	wp_localize_script( 'fc-main', 'FC', $data );

	if ( is_singular( 'pelatihan' ) || is_front_page() || is_post_type_archive( 'pelatihan' ) ) {
		wp_enqueue_script(
			'fc-filters',
			FC_URI . '/assets/js/filters.js',
			array( 'fc-main' ),
			fc_asset_version( 'assets/js/filters.js' ),
			true
		);
		wp_script_add_data( 'fc-filters', 'strategy', 'defer' );
	}

	wp_register_script(
		'fc-forms',
		FC_URI . '/assets/js/forms.js',
		array( 'fc-main' ),
		fc_asset_version( 'assets/js/forms.js' ),
		true
	);
	wp_script_add_data( 'fc-forms', 'strategy', 'defer' );

	if ( is_singular( 'pelatihan' ) ) {
		wp_enqueue_script( 'fc-forms' );
	}

	if ( is_page_template( 'page-templates/pendaftaran.php' ) ) {
		wp_enqueue_script( 'fc-forms' );
		wp_enqueue_script(
			'fc-wizard',
			FC_URI . '/assets/js/wizard.js',
			array( 'fc-forms' ),
			fc_asset_version( 'assets/js/wizard.js' ),
			true
		);
		wp_script_add_data( 'fc-wizard', 'strategy', 'defer' );
	}
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Preconnect to the font host.
 *
 * @param array  $urls          Resource URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function fc_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fc_resource_hints', 10, 2 );

/**
 * Admin assets for the meta boxes.
 *
 * @param string $hook Current admin page.
 */
function fc_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'pelatihan' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_style( 'fc-admin', FC_URI . '/assets/css/admin.css', array(), fc_asset_version( 'assets/css/admin.css' ) );
	wp_enqueue_script( 'fc-admin', FC_URI . '/assets/js/admin.js', array(), fc_asset_version( 'assets/js/admin.js' ), true );
}
add_action( 'admin_enqueue_scripts', 'fc_admin_assets' );
