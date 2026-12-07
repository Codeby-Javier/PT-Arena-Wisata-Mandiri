<?php
/**
 * Meta field registry: one definition drives the admin UI, saving and output.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitise a date coming from a date input or a free text value.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function fc_sanitize_date( $value ) {
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return '';
	}

	$time = strtotime( $value );

	return $time ? gmdate( 'Y-m-d', $time ) : '';
}

/**
 * Sanitise the curriculum groups.
 *
 * @param mixed $value Raw value.
 * @return array
 */
function fc_sanitize_modules( $value ) {
	$groups = array();

	if ( ! is_array( $value ) ) {
		return $groups;
	}

	foreach ( $value as $group ) {
		if ( ! is_array( $group ) ) {
			continue;
		}

		$title = isset( $group['title'] ) ? sanitize_text_field( $group['title'] ) : '';
		$items = array();

		if ( ! empty( $group['items'] ) && is_array( $group['items'] ) ) {
			foreach ( $group['items'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$text = isset( $item['text'] ) ? sanitize_text_field( $item['text'] ) : '';
				if ( '' === $text ) {
					continue;
				}
				$items[] = array(
					'text' => $text,
					'jp'   => isset( $item['jp'] ) ? sanitize_text_field( $item['jp'] ) : '',
				);
			}
		}

		if ( '' === $title && ! $items ) {
			continue;
		}

		$groups[] = array(
			'title' => $title,
			'items' => $items,
		);
	}

	return $groups;
}

/**
 * Sanitise schedule rows.
 *
 * @param mixed $value Raw value.
 * @return array
 */
function fc_sanitize_schedule( $value ) {
	$rows = array();

	if ( ! is_array( $value ) ) {
		return $rows;
	}

	foreach ( $value as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$range = isset( $row['range'] ) ? sanitize_text_field( $row['range'] ) : '';
		$place = isset( $row['place'] ) ? sanitize_text_field( $row['place'] ) : '';

		if ( '' === $range && '' === $place ) {
			continue;
		}

		$rows[] = array(
			'range' => $range,
			'place' => $place,
			'url'   => isset( $row['url'] ) ? esc_url_raw( $row['url'] ) : '',
		);
	}

	return $rows;
}

/**
 * Multi line text kept as a single string, trimmed per line.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function fc_sanitize_lines( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	$lines = array_filter( array_map( 'trim', explode( "\n", sanitize_textarea_field( $value ) ) ), 'strlen' );

	return implode( "\n", $lines );
}

/**
 * Field definitions.
 *
 * @return array
 */
function fc_meta_schema() {
	return array(
		'subtitle'             => array(
			'label'    => __( 'Subjudul', 'fresh-consultant' ),
			'help'     => __( 'Satu baris pendek di bawah judul halaman detail.', 'fresh-consultant' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'highlight'            => array(
			'label'    => __( 'Info highlight', 'fresh-consultant' ),
			'help'     => __( 'Tampil pada pill biru di halaman detail, contoh: Terdaftar Sertifikat Kompeten KEMNAKER RI.', 'fresh-consultant' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'start_date'           => array(
			'label'    => __( 'Tanggal mulai', 'fresh-consultant' ),
			'type'     => 'date',
			'sanitize' => 'fc_sanitize_date',
		),
		'end_date'             => array(
			'label'    => __( 'Tanggal selesai', 'fresh-consultant' ),
			'type'     => 'date',
			'sanitize' => 'fc_sanitize_date',
		),
		'duration_label'       => array(
			'label'    => __( 'Label durasi', 'fresh-consultant' ),
			'help'     => __( 'Kosongkan untuk memakai rentang tanggal di atas.', 'fresh-consultant' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'featured_video'       => array(
			'label'    => __( 'URL video', 'fresh-consultant' ),
			'help'     => __( 'Opsional. Menampilkan tombol putar video di halaman detail.', 'fresh-consultant' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'requirements'         => array(
			'label'    => __( 'Persyaratan peserta', 'fresh-consultant' ),
			'help'     => __( 'Satu persyaratan per baris.', 'fresh-consultant' ),
			'type'     => 'textarea',
			'sanitize' => 'fc_sanitize_lines',
		),
		'facilities'           => array(
			'label'    => __( 'Fasilitas', 'fresh-consultant' ),
			'help'     => __( 'Satu fasilitas per baris.', 'fresh-consultant' ),
			'type'     => 'textarea',
			'sanitize' => 'fc_sanitize_lines',
		),
		'training_methods'     => array(
			'label'    => __( 'Training method', 'fresh-consultant' ),
			'help'     => __( 'Satu metode per baris.', 'fresh-consultant' ),
			'type'     => 'textarea',
			'sanitize' => 'fc_sanitize_lines',
		),
		'modules'              => array(
			'label'    => __( 'Modul yang dipelajari', 'fresh-consultant' ),
			'type'     => 'modules',
			'sanitize' => 'fc_sanitize_modules',
		),
		'schedule'             => array(
			'label'    => __( 'Jadwal pelatihan', 'fresh-consultant' ),
			'type'     => 'schedule',
			'sanitize' => 'fc_sanitize_schedule',
		),
		'registration_enabled' => array(
			'label'    => __( 'Buka pendaftaran', 'fresh-consultant' ),
			'type'     => 'checkbox',
			'sanitize' => 'fc_sanitize_checkbox',
		),
	);
}

/**
 * Checkbox sanitiser.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function fc_sanitize_checkbox( $value ) {
	return ( '1' === $value || 1 === $value || true === $value || 'on' === $value ) ? '1' : '';
}

/**
 * Read a meta value with schema defaults.
 *
 * @param string   $key     Field key without prefix.
 * @param int|null $post_id Post ID.
 * @return mixed
 */
function fc_get_meta( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$schema  = fc_meta_schema();
	$value   = get_post_meta( $post_id, '_pel_' . $key, true );

	if ( '' === $value || null === $value || false === $value ) {
		if ( 'modules' === $schema[ $key ]['type'] || 'schedule' === $schema[ $key ]['type'] ) {
			return array();
		}
		if ( 'registration_enabled' === $key ) {
			return '1';
		}
		return '';
	}

	return $value;
}

/**
 * Save one field, applying the schema sanitiser.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field key without prefix.
 * @param mixed  $value   Raw value.
 */
function fc_update_meta( $post_id, $key, $value ) {
	$schema = fc_meta_schema();

	if ( ! isset( $schema[ $key ] ) ) {
		return;
	}

	$sanitizer = $schema[ $key ]['sanitize'];
	$clean     = call_user_func( $sanitizer, $value );

	if ( '' === $clean || array() === $clean ) {
		delete_post_meta( $post_id, '_pel_' . $key );
		return;
	}

	update_post_meta( $post_id, '_pel_' . $key, $clean );
}

/**
 * Split a stored multi line value into items.
 *
 * @param string $value Stored value.
 * @return array
 */
function fc_lines( $value ) {
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return array();
	}

	return array_values( array_filter( array_map( 'trim', explode( "\n", $value ) ), 'strlen' ) );
}
