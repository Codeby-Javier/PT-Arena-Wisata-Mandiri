<?php
/**
 * AJAX endpoints: catalogue filtering and registration submission.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared request guard.
 *
 * @return bool
 */
function fc_ajax_verified() {
	return isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nonce'] ) ), 'fc_nonce' );
}

/**
 * Return the filtered catalogue grid.
 */
function fc_ajax_filter() {
	$query = fc_pelatihan_query(
		array(
			'paged' => isset( $_POST['paged'] ) ? absint( wp_unslash( $_POST['paged'] ) ) : 1,
		)
	);

	ob_start();
	include FC_DIR . '/template-parts/listing-fragment.php';
	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html'  => $html,
			'found' => (int) $query->found_posts,
		)
	);
}
add_action( 'wp_ajax_fc_filter', 'fc_ajax_filter' );
add_action( 'wp_ajax_nopriv_fc_filter', 'fc_ajax_filter' );

/**
 * Validate a submission coming from either form.
 *
 * @param array $data Raw POST data.
 * @return array Field keyed error messages.
 */
function fc_validate_registration( $data ) {
	$errors = array();
	$source = isset( $data['source'] ) ? sanitize_key( $data['source'] ) : 'inquiry';

	$required = array(
		'name'    => __( 'Nama lengkap wajib diisi.', 'fresh-consultant' ),
		'company' => __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' ),
		'training' => __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' ),
	);

	if ( 'wizard' === $source ) {
		$required['city'] = __( 'Kota wajib diisi.', 'fresh-consultant' );
	}

	foreach ( $required as $field => $message ) {
		if ( empty( $data[ $field ] ) ) {
			$errors[ $field ] = $message;
		}
	}

	if ( empty( $data['email'] ) ) {
		$errors['email'] = __( 'Email wajib diisi.', 'fresh-consultant' );
	} elseif ( ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'Format email tidak valid.', 'fresh-consultant' );
	}

	$phone = isset( $data['phone'] ) ? preg_replace( '/[^0-9]/', '', $data['phone'] ) : '';
	if ( '' === $phone ) {
		$errors['phone'] = __( 'Nomor HP wajib diisi.', 'fresh-consultant' );
	} elseif ( strlen( $phone ) < 9 || strlen( $phone ) > 15 ) {
		$errors['phone'] = __( 'Nomor HP tidak valid.', 'fresh-consultant' );
	}

	if ( 'wizard' === $source ) {
		$participants = isset( $data['participants'] ) ? (int) $data['participants'] : 0;
		if ( $participants < 1 || $participants > 999 ) {
			$errors['participants'] = __( 'Jumlah peserta harus antara 1 dan 999.', 'fresh-consultant' );
		}
		if ( empty( $data['consent'] ) ) {
			$errors['consent'] = __( 'Centang persetujuan untuk melanjutkan.', 'fresh-consultant' );
		}
	}

	if ( ! empty( $data['message'] ) && mb_strlen( $data['message'] ) > 2000 ) {
		$errors['message'] = __( 'Pesan terlalu panjang, maksimal 2000 karakter.', 'fresh-consultant' );
	}

	return $errors;
}

/**
 * Store and notify a registration.
 */
function fc_ajax_register() {
	if ( ! fc_ajax_verified() ) {
		wp_send_json_error( array( 'message' => __( 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.', 'fresh-consultant' ) ), 403 );
	}

	$data = array(
		'name'         => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
		'company'      => isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '',
		'email'        => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'phone'        => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'city'         => isset( $_POST['city'] ) ? sanitize_text_field( wp_unslash( $_POST['city'] ) ) : '',
		'training'     => isset( $_POST['training'] ) ? sanitize_text_field( wp_unslash( $_POST['training'] ) ) : '',
		'participants' => isset( $_POST['participants'] ) ? absint( wp_unslash( $_POST['participants'] ) ) : 0,
		'message'      => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
		'consent'      => isset( $_POST['consent'] ) && '1' === (string) wp_unslash( $_POST['consent'] ) ? '1' : '',
		'source'       => isset( $_POST['source'] ) ? sanitize_key( wp_unslash( $_POST['source'] ) ) : 'inquiry',
		'pelatihan_id' => isset( $_POST['pelatihan_id'] ) ? absint( wp_unslash( $_POST['pelatihan_id'] ) ) : 0,
	);

	// Honeypot and timing guard.
	if ( ! empty( $_POST['fc_hp'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Pendaftaran tidak dapat diproses.', 'fresh-consultant' ) ), 400 );
	}

	$started = isset( $_POST['started'] ) ? absint( wp_unslash( $_POST['started'] ) ) : 0;
	if ( $started && ( time() - $started ) < 3 ) {
		wp_send_json_error( array( 'message' => __( 'Formulir terkirim terlalu cepat. Silakan coba lagi.', 'fresh-consultant' ) ), 400 );
	}

	$errors = fc_validate_registration( $data );
	if ( $errors ) {
		wp_send_json_error(
			array(
				'message' => __( 'Periksa kembali data yang Anda isi.', 'fresh-consultant' ),
				'errors'  => $errors,
			),
			422
		);
	}

	$rate_key = 'fc_rate_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown' );
	if ( get_transient( $rate_key ) ) {
		wp_send_json_error( array( 'message' => __( 'Terlalu banyak percobaan. Tunggu sebentar lalu coba lagi.', 'fresh-consultant' ) ), 429 );
	}
	set_transient( $rate_key, 1, 30 );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'publish',
			'post_title'  => $data['name'] ? $data['name'] : $data['email'],
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error( array( 'message' => __( 'Pendaftaran gagal dikirim. Silakan coba lagi.', 'fresh-consultant' ) ), 500 );
	}

	update_post_meta( $post_id, '_reg_name', $data['name'] );
	update_post_meta( $post_id, '_reg_company', $data['company'] );
	update_post_meta( $post_id, '_reg_email', $data['email'] );
	update_post_meta( $post_id, '_reg_phone', $data['phone'] );
	update_post_meta( $post_id, '_reg_city', $data['city'] );
	update_post_meta( $post_id, '_reg_training', $data['training'] );
	update_post_meta( $post_id, '_reg_participants', $data['participants'] );
	update_post_meta( $post_id, '_reg_message', $data['message'] );
	update_post_meta( $post_id, '_reg_source', $data['source'] );
	update_post_meta( $post_id, '_reg_pelatihan', $data['pelatihan_id'] );
	update_post_meta( $post_id, '_reg_submitted', current_time( 'mysql' ) );

	fc_send_registration_mail( $post_id, $data );

	wp_send_json_success(
		array(
			'message' => __( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda.', 'fresh-consultant' ),
			'id'      => (int) $post_id,
		)
	);
}
add_action( 'wp_ajax_fc_register', 'fc_ajax_register' );
add_action( 'wp_ajax_nopriv_fc_register', 'fc_ajax_register' );
