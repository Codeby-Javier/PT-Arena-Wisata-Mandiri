<?php
/**
 * Custom post types.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Training catalogue and registration entries.
 */
function fc_register_post_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'          => array(
				'name'               => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Baru', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'edit_item'          => __( 'Ubah Pelatihan', 'fresh-consultant' ),
				'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
				'not_found'          => __( 'Pelatihan tidak ditemukan', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pelatihan di tempat sampah', 'fresh-consultant' ),
				'menu_name'          => __( 'Pelatihan', 'fresh-consultant' ),
			),
			'public'          => true,
			'has_archive'     => 'pelatihan',
			'rewrite'         => array(
				'slug'       => 'pelatihan',
				'with_front' => false,
			),
			'menu_icon'       => 'dashicons-welcome-learn-more',
			'menu_position'   => 20,
			'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'pendaftaran',
		array(
			'labels'              => array(
				'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
				'edit_item'     => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
				'view_item'     => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
				'search_items'  => __( 'Cari Pendaftaran', 'fresh-consultant' ),
				'not_found'     => __( 'Belum ada pendaftaran', 'fresh-consultant' ),
				'menu_name'     => __( 'Pendaftaran', 'fresh-consultant' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-clipboard',
			'menu_position'       => 21,
			'supports'            => array( 'title' ),
			'exclude_from_search' => true,
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'fc_register_post_types' );

/**
 * Flush rewrite rules once after activation so /pelatihan/ works immediately.
 */
function fc_flush_rewrites() {
	fc_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_flush_rewrites' );
