<?php
/**
 * Notification emails for registrations.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Send the admin notification and the visitor confirmation.
 *
 * @param int   $post_id Registration post ID.
 * @param array $data    Submitted data.
 * @return bool
 */
function fc_send_registration_mail( $post_id, $data ) {
	$company = fc_company();
	$admin   = get_option( 'admin_email' );

	$lines = array(
		'Nama Lengkap   : ' . $data['name'],
		'Nama Perusahaan: ' . $data['company'],
		'Email          : ' . $data['email'],
		'No HP          : ' . $data['phone'],
		'Kota           : ' . $data['city'],
		'Judul Pelatihan: ' . $data['training'],
		'Jumlah Peserta : ' . ( $data['participants'] ? $data['participants'] : '-' ),
		'Sumber         : ' . ( 'wizard' === $data['source'] ? 'Formulir pendaftaran' : 'Formulir halaman pelatihan' ),
		'Pesan          : ' . ( $data['message'] ? $data['message'] : '-' ),
		'',
		'Lihat detail: ' . get_edit_post_link( $post_id, '' ),
	);

	$subject = sprintf( '[%s] Pendaftaran baru: %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $data['training'] );
	$body    = "Pendaftaran pelatihan baru.\n\n" . implode( "\n", $lines ) . "\n";

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( is_email( $data['email'] ) ) {
		$headers[] = 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>';
	}

	$sent = wp_mail( $admin, $subject, $body, $headers );

	if ( is_email( $data['email'] ) ) {
		$reply_lines = array(
			'Halo ' . $data['name'] . ',',
			'',
			'Terima kasih, pendaftaran Anda sudah kami terima dengan detail berikut:',
			'',
			'Pelatihan      : ' . $data['training'],
			'Jumlah peserta : ' . ( $data['participants'] ? $data['participants'] : '-' ),
			'Perusahaan     : ' . $data['company'],
			'',
			'Tim ' . $company['name'] . ' akan menghubungi Anda melalui email atau nomor ' . $data['phone'] . ' untuk proses selanjutnya.',
			'',
			'Butuh bantuan segera? Hubungi ' . $company['phone'] . ' atau balas email ini.',
			'',
			$company['name'],
			$company['address'],
		);

		wp_mail(
			$data['email'],
			sprintf( 'Pendaftaran diterima: %s', $data['training'] ),
			implode( "\n", $reply_lines ),
			$headers
		);
	}

	return (bool) $sent;
}
