<?php
/**
 * Admin meta boxes for the training post type.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the boxes.
 */
function fc_add_meta_boxes() {
	add_meta_box( 'fc-details', __( 'Detail Pelatihan', 'fresh-consultant' ), 'fc_render_details_box', 'pelatihan', 'side', 'default' );
	add_meta_box( 'fc-curriculum', __( 'Kurikulum dan Informasi', 'fresh-consultant' ), 'fc_render_curriculum_box', 'pelatihan', 'normal', 'high' );
	add_meta_box( 'fc-registration', __( 'Data Pendaftar', 'fresh-consultant' ), 'fc_render_registration_box', 'pendaftaran', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_add_meta_boxes' );

/**
 * Nonce shared by both boxes.
 */
function fc_meta_nonce_field() {
	wp_nonce_field( 'fc_save_meta', 'fc_meta_nonce' );
}

/**
 * Side box: dates, highlight and availability.
 *
 * @param WP_Post $post Current post.
 */
function fc_render_details_box( $post ) {
	fc_meta_nonce_field();

	$schema = fc_meta_schema();
	$fields = array( 'subtitle', 'highlight', 'start_date', 'end_date', 'duration_label', 'featured_video' );

	foreach ( $fields as $key ) {
		$field = $schema[ $key ];
		$value = fc_get_meta( $key, $post->ID );
		printf( '<p class="fc-field"><label for="fc-%1$s">%2$s</label>', esc_attr( $key ), esc_html( $field['label'] ) );
		printf(
			'<input type="%1$s" id="fc-%2$s" name="fc_meta[%2$s]" value="%3$s" class="widefat">',
			esc_attr( $field['type'] ),
			esc_attr( $key ),
			esc_attr( (string) $value )
		);
		if ( ! empty( $field['help'] ) ) {
			printf( '<span class="fc-field__help">%s</span>', esc_html( $field['help'] ) );
		}
		echo '</p>';
	}

	$enabled = fc_get_meta( 'registration_enabled', $post->ID );
	?>
	<p class="fc-field">
		<label>
			<input type="checkbox" name="fc_meta[registration_enabled]" value="1" <?php checked( '1', $enabled ); ?>>
			<?php esc_html_e( 'Tampilkan tombol dan formulir pendaftaran', 'fresh-consultant' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Main box: descriptive lists plus the two repeaters.
 *
 * @param WP_Post $post Current post.
 */
function fc_render_curriculum_box( $post ) {
	$schema = fc_meta_schema();
	$lists  = array(
		'requirements'     => __( 'Satu persyaratan per baris', 'fresh-consultant' ),
		'facilities'       => __( 'Satu fasilitas per baris', 'fresh-consultant' ),
		'training_methods' => __( 'Satu metode per baris', 'fresh-consultant' ),
	);

	foreach ( $lists as $key => $help ) {
		$value = fc_get_meta( $key, $post->ID );
		?>
		<p class="fc-field">
			<label for="fc-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $schema[ $key ]['label'] ); ?></label>
			<textarea id="fc-<?php echo esc_attr( $key ); ?>" name="fc_meta[<?php echo esc_attr( $key ); ?>]" rows="5" class="widefat"><?php echo esc_textarea( (string) $value ); ?></textarea>
			<span class="fc-field__help"><?php echo esc_html( $help ); ?></span>
		</p>
		<?php
	}

	$modules = fc_get_meta( 'modules', $post->ID );
	if ( ! is_array( $modules ) ) {
		$modules = array();
	}
	?>
	<div class="fc-repeater" data-repeater="modules">
		<h3><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h3>
		<p class="fc-field__help"><?php esc_html_e( 'Setiap kelompok tampil sebagai accordion. Isi JP bila modul memiliki bobot jam pelajaran.', 'fresh-consultant' ); ?></p>

		<div class="fc-repeater__rows" data-rows>
			<?php
			$group_index = 0;
			foreach ( $modules as $group ) :
				$title = isset( $group['title'] ) ? $group['title'] : '';
				$items = isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array();
				?>
				<div class="fc-group" data-row>
					<div class="fc-group__head">
						<input type="text" name="fc_meta[modules][<?php echo (int) $group_index; ?>][title]" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php esc_attr_e( 'Nama kelompok, contoh: Kelompok Dasar', 'fresh-consultant' ); ?>" class="widefat">
						<button type="button" class="button-link fc-remove" data-remove><?php esc_html_e( 'Hapus', 'fresh-consultant' ); ?></button>
					</div>
					<div class="fc-group__items" data-items>
						<?php
						$item_index = 0;
						foreach ( $items as $item ) :
							?>
							<div class="fc-item" data-row>
								<input type="text" name="fc_meta[modules][<?php echo (int) $group_index; ?>][items][<?php echo (int) $item_index; ?>][text]" value="<?php echo esc_attr( isset( $item['text'] ) ? $item['text'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Nama modul', 'fresh-consultant' ); ?>">
								<input type="text" name="fc_meta[modules][<?php echo (int) $group_index; ?>][items][<?php echo (int) $item_index; ?>][jp]" value="<?php echo esc_attr( isset( $item['jp'] ) ? $item['jp'] : '' ); ?>" placeholder="JP" class="fc-item__jp">
								<button type="button" class="button-link fc-remove" data-remove aria-label="<?php esc_attr_e( 'Hapus modul', 'fresh-consultant' ); ?>">&times;</button>
							</div>
							<?php
							++$item_index;
						endforeach;
						?>
					</div>
					<button type="button" class="button fc-add-item" data-add-item><?php esc_html_e( '+ Modul', 'fresh-consultant' ); ?></button>
					<input type="hidden" data-group-index value="<?php echo (int) $group_index; ?>">
					<input type="hidden" data-item-index value="<?php echo (int) $item_index; ?>">
				</div>
				<?php
				++$group_index;
			endforeach;
			?>
		</div>

		<button type="button" class="button button-primary" data-add-group><?php esc_html_e( '+ Kelompok modul', 'fresh-consultant' ); ?></button>

		<template data-template-group>
			<div class="fc-group" data-row>
				<div class="fc-group__head">
					<input type="text" name="fc_meta[modules][__g__][title]" placeholder="<?php esc_attr_e( 'Nama kelompok', 'fresh-consultant' ); ?>" class="widefat">
					<button type="button" class="button-link fc-remove" data-remove><?php esc_html_e( 'Hapus', 'fresh-consultant' ); ?></button>
				</div>
				<div class="fc-group__items" data-items></div>
				<button type="button" class="button fc-add-item" data-add-item><?php esc_html_e( '+ Modul', 'fresh-consultant' ); ?></button>
				<input type="hidden" data-group-index value="__g__">
				<input type="hidden" data-item-index value="0">
			</div>
		</template>

		<template data-template-item>
			<div class="fc-item" data-row>
				<input type="text" name="fc_meta[modules][__g__][items][__i__][text]" placeholder="<?php esc_attr_e( 'Nama modul', 'fresh-consultant' ); ?>">
				<input type="text" name="fc_meta[modules][__g__][items][__i__][jp]" placeholder="JP" class="fc-item__jp">
				<button type="button" class="button-link fc-remove" data-remove aria-label="<?php esc_attr_e( 'Hapus modul', 'fresh-consultant' ); ?>">&times;</button>
			</div>
		</template>
		<input type="hidden" data-next-group value="<?php echo (int) $group_index; ?>">
	</div>

	<?php
	$schedule = fc_get_meta( 'schedule', $post->ID );
	if ( ! is_array( $schedule ) ) {
		$schedule = array();
	}
	?>
	<div class="fc-repeater" data-repeater="schedule">
		<h3><?php esc_html_e( 'Jadwal Pelatihan', 'fresh-consultant' ); ?></h3>
		<div class="fc-repeater__rows" data-rows>
			<?php
			$row_index = 0;
			foreach ( $schedule as $row ) :
				?>
				<div class="fc-schedule-row" data-row>
					<input type="text" name="fc_meta[schedule][<?php echo (int) $row_index; ?>][range]" value="<?php echo esc_attr( isset( $row['range'] ) ? $row['range'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Tanggal, contoh: 12 - 16 Agustus 2026', 'fresh-consultant' ); ?>">
					<input type="text" name="fc_meta[schedule][<?php echo (int) $row_index; ?>][place]" value="<?php echo esc_attr( isset( $row['place'] ) ? $row['place'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Tempat', 'fresh-consultant' ); ?>">
					<input type="url" name="fc_meta[schedule][<?php echo (int) $row_index; ?>][url]" value="<?php echo esc_attr( isset( $row['url'] ) ? $row['url'] : '' ); ?>" placeholder="<?php esc_attr_e( 'URL pendaftaran', 'fresh-consultant' ); ?>">
					<button type="button" class="button-link fc-remove" data-remove aria-label="<?php esc_attr_e( 'Hapus baris', 'fresh-consultant' ); ?>">&times;</button>
				</div>
				<?php
				++$row_index;
			endforeach;
			?>
		</div>
		<button type="button" class="button button-primary" data-add-schedule><?php esc_html_e( '+ Baris jadwal', 'fresh-consultant' ); ?></button>
		<template data-template-schedule>
			<div class="fc-schedule-row" data-row>
				<input type="text" name="fc_meta[schedule][__i__][range]" placeholder="<?php esc_attr_e( 'Tanggal', 'fresh-consultant' ); ?>">
				<input type="text" name="fc_meta[schedule][__i__][place]" placeholder="<?php esc_attr_e( 'Tempat', 'fresh-consultant' ); ?>">
				<input type="url" name="fc_meta[schedule][__i__][url]" placeholder="<?php esc_attr_e( 'URL pendaftaran', 'fresh-consultant' ); ?>">
				<button type="button" class="button-link fc-remove" data-remove aria-label="<?php esc_attr_e( 'Hapus baris', 'fresh-consultant' ); ?>">&times;</button>
			</div>
		</template>
		<input type="hidden" data-next-schedule value="<?php echo (int) $row_index; ?>">
	</div>
	<?php
}

/**
 * Persist the fields.
 *
 * @param int $post_id Post ID.
 */
function fc_save_meta( $post_id ) {
	if ( ! isset( $_POST['fc_meta_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['fc_meta_nonce'] ) ), 'fc_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) || 'pelatihan' !== get_post_type( $post_id ) ) {
		return;
	}

	$raw = isset( $_POST['fc_meta'] ) && is_array( $_POST['fc_meta'] ) ? wp_unslash( $_POST['fc_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	foreach ( fc_meta_schema() as $key => $field ) {
		$value = array_key_exists( $key, $raw ) ? $raw[ $key ] : '';
		fc_update_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_pelatihan', 'fc_save_meta' );

/**
 * Read only summary of a registration.
 *
 * @param WP_Post $post Registration post.
 */
function fc_render_registration_box( $post ) {
	$rows = array(
		'Nama Lengkap'    => get_post_meta( $post->ID, '_reg_name', true ),
		'Nama Perusahaan' => get_post_meta( $post->ID, '_reg_company', true ),
		'Email'           => get_post_meta( $post->ID, '_reg_email', true ),
		'No HP'           => get_post_meta( $post->ID, '_reg_phone', true ),
		'Kota'            => get_post_meta( $post->ID, '_reg_city', true ),
		'Judul Pelatihan' => get_post_meta( $post->ID, '_reg_training', true ),
		'Jumlah Peserta'  => get_post_meta( $post->ID, '_reg_participants', true ),
		'Pesan'           => get_post_meta( $post->ID, '_reg_message', true ),
		'Sumber'          => get_post_meta( $post->ID, '_reg_source', true ),
		'Dikirim'         => get_post_meta( $post->ID, '_reg_submitted', true ),
	);

	echo '<table class="widefat striped">';
	foreach ( $rows as $label => $value ) {
		if ( '' === $value ) {
			continue;
		}
		printf( '<tr><th style="width:180px">%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $value ) );
	}
	echo '</table>';
}

/**
 * Admin list columns for registrations.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function fc_registration_columns( $columns ) {
	return array(
		'cb'          => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'       => __( 'Nama', 'fresh-consultant' ),
		'company'     => __( 'Perusahaan', 'fresh-consultant' ),
		'email'       => __( 'Email', 'fresh-consultant' ),
		'phone'       => __( 'No HP', 'fresh-consultant' ),
		'training'    => __( 'Pelatihan', 'fresh-consultant' ),
		'participants' => __( 'Peserta', 'fresh-consultant' ),
		'date'        => __( 'Tanggal', 'fresh-consultant' ),
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_registration_columns' );

/**
 * Render the registration columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function fc_registration_column_content( $column, $post_id ) {
	$map = array(
		'company'      => '_reg_company',
		'email'        => '_reg_email',
		'phone'        => '_reg_phone',
		'training'     => '_reg_training',
		'participants' => '_reg_participants',
	);

	if ( isset( $map[ $column ] ) ) {
		echo esc_html( (string) get_post_meta( $post_id, $map[ $column ], true ) );
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_registration_column_content', 10, 2 );
