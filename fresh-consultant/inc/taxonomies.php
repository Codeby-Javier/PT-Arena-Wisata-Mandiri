<?php
/**
 * Taxonomies that drive the catalogue filters.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register kategori, metode, sertifikasi and lokasi.
 */
function fc_register_taxonomies() {
	$shared = array(
		'public'            => true,
		'hierarchical'      => false,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'with_front' => false ),
	);

	register_taxonomy(
		'kategori',
		'pelatihan',
		array_merge(
			$shared,
			array(
				'labels' => array(
					'name'          => __( 'Kategori', 'fresh-consultant' ),
					'singular_name' => __( 'Kategori', 'fresh-consultant' ),
					'menu_name'     => __( 'Kategori', 'fresh-consultant' ),
				),
				'rewrite' => array( 'slug' => 'kategori-pelatihan', 'with_front' => false ),
			)
		)
	);

	register_taxonomy(
		'metode',
		'pelatihan',
		array_merge(
			$shared,
			array(
				'labels' => array(
					'name'          => __( 'Metode', 'fresh-consultant' ),
					'singular_name' => __( 'Metode', 'fresh-consultant' ),
					'menu_name'     => __( 'Metode', 'fresh-consultant' ),
				),
				'rewrite' => array( 'slug' => 'metode', 'with_front' => false ),
			)
		)
	);

	register_taxonomy(
		'sertifikasi',
		'pelatihan',
		array_merge(
			$shared,
			array(
				'labels' => array(
					'name'          => __( 'Sertifikasi', 'fresh-consultant' ),
					'singular_name' => __( 'Sertifikasi', 'fresh-consultant' ),
					'menu_name'     => __( 'Sertifikasi', 'fresh-consultant' ),
				),
				'rewrite' => array( 'slug' => 'jenis', 'with_front' => false ),
			)
		)
	);

	register_taxonomy(
		'lokasi',
		'pelatihan',
		array_merge(
			$shared,
			array(
				'labels' => array(
					'name'          => __( 'Lokasi', 'fresh-consultant' ),
					'singular_name' => __( 'Lokasi', 'fresh-consultant' ),
					'menu_name'     => __( 'Lokasi', 'fresh-consultant' ),
				),
				'rewrite' => array( 'slug' => 'lokasi', 'with_front' => false ),
			)
		)
	);
}
add_action( 'init', 'fc_register_taxonomies' );

/**
 * Terms created with the demo content.
 *
 * @return array
 */
function fc_default_terms() {
	return array(
		'kategori'    => array( 'K3 & Safety', 'Konstruksi', 'Minyak & Gas', 'Manajemen' ),
		'metode'      => array( 'Online', 'Tatap Muka (Offline)' ),
		'sertifikasi' => array( 'Sertifikasi', 'Non Sertifikasi' ),
		'lokasi'      => array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Online' ),
	);
}
