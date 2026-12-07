<?php
/**
 * One click demo content, so the theme never renders empty on a fresh install.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the tools page.
 */
function fc_demo_menu() {
	add_theme_page(
		__( 'Demo Content', 'fresh-consultant' ),
		__( 'Demo Content', 'fresh-consultant' ),
		'manage_options',
		'fc-demo-content',
		'fc_demo_page'
	);
}
add_action( 'admin_menu', 'fc_demo_menu' );

/**
 * Tools page with the import button.
 */
function fc_demo_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['fc_demo_import'] ) && check_admin_referer( 'fc_demo_import' ) ) {
		$result = fc_import_demo();
		printf(
			'<div class="notice notice-success"><p>%s</p></div>',
			esc_html(
				sprintf(
					/* translators: 1: posts, 2: terms, 3: pages */
					__( 'Demo content ready: %1$d pelatihan, %2$d kategori, %3$d halaman.', 'fresh-consultant' ),
					$result['posts'],
					$result['terms'],
					$result['pages']
				)
			)
		);
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Demo Content', 'fresh-consultant' ); ?></h1>
		<p><?php esc_html_e( 'Membuat 24 pelatihan contoh, halaman utama, halaman pendaftaran, artikel, aktivitas, kontak, serta menu navigasi. Aman dijalankan berulang kali: data yang sudah ada dilewati.', 'fresh-consultant' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'fc_demo_import' ); ?>
			<input type="hidden" name="fc_demo_import" value="1">
			<?php submit_button( __( 'Import demo content', 'fresh-consultant' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Import attachment from a bundled theme image.
 *
 * @param string $filename File inside assets/img.
 * @param string $alt      Alt text.
 * @return int Attachment ID, 0 on failure.
 */
function fc_demo_image( $filename, $alt = '' ) {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_fc_demo_image', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $filename, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);

	if ( $existing ) {
		return (int) $existing[0];
	}

	$source = FC_DIR . '/assets/img/' . $filename;
	if ( ! file_exists( $source ) ) {
		return 0;
	}

	$contents = file_get_contents( $source ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$upload   = wp_upload_bits( $filename, null, $contents );

	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$mime = 'image/png' === wp_check_filetype( $filename )['type'] ? 'image/png' : 'image/jpeg';

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $mime,
			'post_title'     => $alt ? $alt : $filename,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, '_fc_demo_image', $filename );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );

	return (int) $attachment_id;
}

/**
 * Demo training titles.
 *
 * @return array
 */
function fc_demo_titles() {
	return array(
		'sertifikasi'     => array(
			'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2',
			'Pelatihan Ahli K3 Umum',
			'Pelatihan Ahli K3 Konstruksi',
			'Pelatihan Teknisi K3 Listrik',
			'Pelatihan Ahli K3 Kimia',
			'Pelatihan Petugas K3 Kebakaran Kelas D',
			'Pelatihan Operator Mobile Crane Kelas III',
			'Pelatihan Ahli K3 Migas',
			'Pelatihan Safety Inspector',
			'Pelatihan Juru Las Kelas 1',
			'Pelatihan Operator Forklift Kelas III',
			'Pelatihan Ahli K3 Lingkungan Kerja',
		),
		'non-sertifikasi' => array(
			'Training K3 Awareness',
			'Pelatihan Basic Fire Fighting',
			'Pelatihan First Aid dan CPR',
			'Pelatihan Working at Height',
			'Pelatihan Confined Space Entry',
			'Pelatihan Hazard Identification dan Risk Assessment',
			'Pelatihan Manual Handling',
			'Pelatihan Scaffolding Awareness',
			'Pelatihan Defensive Driving',
			'Pelatihan Emergency Response Team',
			'Pelatihan Safety Leadership',
			'Pelatihan ISO 45001 Awareness',
		),
	);
}

/**
 * Curriculum used by every demo item, with a couple of variations.
 *
 * @param bool $extended Whether to add the advanced group.
 * @return array
 */
function fc_demo_modules( $extended = false ) {
	$groups = array(
		array(
			'title' => 'Kelompok Dasar',
			'items' => array(
				array( 'text' => 'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian', 'jp' => '2' ),
				array( 'text' => 'Karakteristik Lanjut Kerja Terbatas dan Lantai Kerja Sementara', 'jp' => '1' ),
				array( 'text' => 'Alat Pengaman dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak', 'jp' => '1' ),
				array( 'text' => 'Prinsip Pencegahan Faktor Jatuh', 'jp' => '1' ),
			),
		),
		array(
			'title' => 'Kelompok Inti',
			'items' => array(
				array( 'text' => 'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan', 'jp' => '4' ),
				array( 'text' => 'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Mining', 'jp' => '2' ),
				array( 'text' => 'Teori dan Praktek Teknik Menahan dan Menurunkan Barang dengan Sistem Katrol', 'jp' => '1' ),
			),
		),
		array(
			'title' => 'Kelompok Penunjang',
			'items' => array(
				array( 'text' => 'Teori dan Praktek Upaya Penyclamatan dalam Keadaan Darurat', 'jp' => '2' ),
				array( 'text' => 'Evaluasi akhir dan uji kompetensi peserta', 'jp' => '1' ),
			),
		),
	);

	if ( $extended ) {
		$groups[] = array(
			'title' => 'Kelompok Lanjutan',
			'items' => array(
				array( 'text' => 'Studi kasus insiden kerja dan analisis akar masalah', 'jp' => '2' ),
				array( 'text' => 'Penyusunan rencana kerja aman di area terbatas', 'jp' => '2' ),
			),
		);
	}

	return $groups;
}

/**
 * Create pages and assign the blog page.
 *
 * @return int Number of pages created.
 */
function fc_demo_pages() {
	$created = 0;

	$pages = array(
		'beranda'      => array(
			'title'   => 'Beranda',
			'content' => '',
		),
		'tentang-kami' => array(
			'title'   => 'Tentang Kami',
			'content' => "<h2>Mitra pelatihan dan sertifikasi kompetensi</h2>\n<p>PT Fresh Galang Mandiri mendampingi perusahaan dalam membangun budaya kerja yang aman melalui pelatihan, sertifikasi, dan konsultasi sistem manajemen K3. Setiap program dirancang bersama tim kami agar sesuai dengan risiko nyata di lapangan.</p>\n<h3>Pendekatan kami</h3>\n<p>Kami memulai dari pemetaan kebutuhan kompetensi, menyusun kurikulum bersama instruktur, lalu menutup rangkaian program dengan uji kompetensi dan laporan hasil. Peserta keluar dengan keterampilan yang bisa langsung diterapkan, bukan hanya sertifikat.</p>\n<h3>Instruktur</h3>\n<p>Tim pengajar kami adalah praktisi dengan pengalaman proyek konstruksi, migas, dan manufaktur, sehingga setiap sesi memakai contoh kasus yang relevan dengan industri peserta.</p>",
		),
		'kontak'       => array(
			'title'   => 'Kontak',
			'content' => "<h2>Hubungi tim kami</h2>\n<p>Ceritakan kebutuhan pelatihan perusahaan Anda. Kami membalas pada hari kerja yang sama.</p>",
		),
		'artikel'      => array(
			'title'   => 'Artikel',
			'content' => '',
		),
		'aktivitas'    => array(
			'title'   => 'Aktivitas',
			'content' => "<p>Aktivitas pelatihan terbaru yang dijalankan tim kami bersama mitra industri.</p>",
		),
		'pendaftaran'  => array(
			'title'   => 'Pendaftaran',
			'content' => '',
			'template' => 'page-templates/pendaftaran.php',
		),
	);

	foreach ( $pages as $slug => $data ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_content' => $data['content'],
			)
		);

		if ( ! $page_id || is_wp_error( $page_id ) ) {
			continue;
		}

		if ( ! empty( $data['template'] ) ) {
			update_post_meta( $page_id, '_wp_page_template', $data['template'] );
		}

		++$created;
	}

	$front = get_page_by_path( 'beranda' );
	$blog  = get_page_by_path( 'artikel' );

	if ( $blog ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_for_posts', $blog->ID );
	}

	if ( $front ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front->ID );
	}

	return $created;
}

/**
 * Create the main and footer menus.
 */
function fc_demo_menus() {
	$main = wp_get_nav_menu_object( 'Menu Utama' );

	if ( ! $main ) {
		$menu_id = wp_create_nav_menu( 'Menu Utama' );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}

		$items = array(
			array( 'Beranda', home_url( '/' ) ),
			array( 'Tentang Kami', fc_page_url( 'tentang-kami' ) ),
			array( 'Pelatihan', (string) get_post_type_archive_link( 'pelatihan' ) ),
			array( 'Artikel', fc_page_url( 'artikel' ) ),
			array( 'Aktivitas', fc_page_url( 'aktivitas' ) ),
			array( 'Kontak', fc_page_url( 'kontak' ) ),
		);

		foreach ( $items as $item ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item[0],
					'menu-item-url'    => $item[1],
					'menu-item-status' => 'publish',
				)
			);
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}

/**
 * Import everything.
 *
 * @return array Counts.
 */
function fc_import_demo() {
	$result = array(
		'posts' => 0,
		'terms' => 0,
		'pages' => 0,
	);

	foreach ( fc_default_terms() as $taxonomy => $names ) {
		foreach ( $names as $name ) {
			if ( ! term_exists( $name, $taxonomy ) ) {
				$term = wp_insert_term( $name, $taxonomy );
				if ( ! is_wp_error( $term ) ) {
					++$result['terms'];
				}
			}
		}
	}

	$result['pages'] = fc_demo_pages();
	fc_demo_menus();

	$titles    = fc_demo_titles();
	$locations = array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Online' );
	$categories = array( 'K3 & Safety', 'Konstruksi', 'Minyak & Gas', 'Manajemen' );
	$index     = 0;

	foreach ( $titles as $kind => $list ) {
		foreach ( $list as $position => $title ) {
			$exists = new WP_Query(
				array(
					'post_type'              => 'pelatihan',
					'post_status'            => 'any',
					'title'                  => $title,
					'posts_per_page'         => 1,
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			);
			if ( $exists->have_posts() ) {
				wp_reset_postdata();
				continue;
			}
			wp_reset_postdata();

			$start_month = ( ( $index % 6 ) + 1 );
			$start_date  = sprintf( '2026-%02d-%02d', $start_month, 8 + ( $index % 3 ) * 2 );
			$end_date    = sprintf( '2026-%02d-%02d', $start_month, 10 + ( $index % 3 ) * 2 );
			$location    = 'Online' === $locations[ $index % 4 ] && 'sertifikasi' === $kind ? 'Yogyakarta' : $locations[ $index % 4 ];
			$category    = $categories[ $index % 4 ];
			$method      = 'Online' === $location ? 'Online' : 'Tatap Muka (Offline)';

			$content = '<p>Terjadi dari kegiatan adalah salah satu penyebab kematan paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha yang memiliki kegiatan, terdapat risiko cedera karena proses kerja yang dilakukan sehari-hari. Program ini memetakan sumber bahaya, menilai risiko, lalu melatih peserta menerapkan pengendalian yang sesuai dengan kondisi kerja mereka.</p>';
			$content .= '<p>Peserta akan belajar menyusun rencana kerja aman, memilih alat pelindung diri yang tepat, serta melakukan evaluasi lapangan bersama instruktur berpengalaman. Materi disampaikan melalui presentasi, diskusi kasus, dan simulasi.</p>';

			$post_id = wp_insert_post(
				array(
					'post_type'    => 'pelatihan',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_content' => $content,
					'post_excerpt' => sprintf( 'Program %s untuk meningkatkan kompetensi dan kepatuhan K3 di lingkungan kerja.', $kind ),
					'menu_order'   => $position,
				)
			);

			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}

			wp_set_object_terms( $post_id, $kind, 'sertifikasi' );
			wp_set_object_terms( $post_id, $category, 'kategori' );
			wp_set_object_terms( $post_id, $method, 'metode' );
			wp_set_object_terms( $post_id, $location, 'lokasi' );

			fc_update_meta( $post_id, 'subtitle', 'Program pelatihan kompetensi bersama instruktur praktisi.' );
			fc_update_meta( $post_id, 'highlight', 'sertifikasi' === $kind ? 'Terdaftar Sertifikat Kompeten KEMNAKER RI (Lulus Ujian Evaluasi)' : 'Pelatihan peningkatan kompetensi tanpa uji sertifikasi' );
			fc_update_meta( $post_id, 'start_date', $start_date );
			fc_update_meta( $post_id, 'end_date', $end_date );
			fc_update_meta( $post_id, 'requirements', "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBersertifikasi baik\nBekerja penuh di instansi yang bersangkutan" );
			fc_update_meta( $post_id, 'facilities', "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir" );
			fc_update_meta( $post_id, 'training_methods', "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation" );
			fc_update_meta( $post_id, 'modules', fc_demo_modules( 0 === $index % 3 ) );
			fc_update_meta(
				$post_id,
				'schedule',
				array(
					array(
						'range' => fc_date_range( $start_date, $end_date ),
						'place' => 'Online' === $location ? 'Zoom Meeting' : $location,
						'url'   => fc_registration_url( $post_id ),
					),
				)
			);
			fc_update_meta( $post_id, 'registration_enabled', '1' );

			$image_id = fc_demo_image( 'thumb-' . ( ( $index % 4 ) + 1 ) . '.jpg', $title );
			if ( $image_id ) {
				set_post_thumbnail( $post_id, $image_id );
			}

			++$result['posts'];
			++$index;
		}
	}

	return $result;
}

/**
 * Whether the demo content is created automatically when the theme is
 * activated. Define FC_AUTO_SEED as false in wp-config.php to opt out.
 *
 * @return bool
 */
function fc_auto_seed_enabled() {
	return ! defined( 'FC_AUTO_SEED' ) || FC_AUTO_SEED;
}

/**
 * Activate a usable site in one step: pretty permalinks, demo content, pages,
 * menus and a static front page. Runs once and never overwrites existing data.
 */
function fc_activate_site() {
	if ( ! fc_auto_seed_enabled() || get_option( 'fc_demo_seeded' ) ) {
		return;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'pelatihan',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( $existing ) {
		update_option( 'fc_demo_seeded', gmdate( 'c' ) );
		return;
	}

	// Pretty permalinks are required for /pelatihan/ and /pendaftaran/ to work.
	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	$result = fc_import_demo();

	flush_rewrite_rules( false );

	update_option( 'fc_demo_seeded', gmdate( 'c' ) );
	set_transient(
		'fc_demo_notice',
		array(
			'posts' => (int) $result['posts'],
			'pages' => (int) $result['pages'],
			'terms' => (int) $result['terms'],
		),
		HOUR_IN_SECONDS * 12
	);
}
add_action( 'after_switch_theme', 'fc_activate_site', 20 );

/**
 * Confirm what was created, once, right after activation.
 */
function fc_demo_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = get_transient( 'fc_demo_notice' );

	if ( ! $notice ) {
		return;
	}

	delete_transient( 'fc_demo_notice' );

	printf(
		'<div class="notice notice-success is-dismissible"><p><strong>%s</strong> %s <a href="%s">%s</a> &middot; <a href="%s">%s</a></p></div>',
		esc_html__( 'Tema siap dipakai.', 'fresh-consultant' ),
		esc_html(
			sprintf(
				/* translators: 1: trainings, 2: pages, 3: terms */
				__( 'Demo content dibuat otomatis: %1$d pelatihan, %2$d halaman, %3$d kategori. Permalinks dan halaman depan sudah diatur.', 'fresh-consultant' ),
				(int) $notice['posts'],
				(int) $notice['pages'],
				(int) $notice['terms']
			)
		),
		esc_url( home_url( '/' ) ),
		esc_html__( 'Lihat situs', 'fresh-consultant' ),
		esc_url( admin_url( 'themes.php?page=fc-demo-content' ) ),
		esc_html__( 'Kelola demo content', 'fresh-consultant' )
	);
}
add_action( 'admin_notices', 'fc_demo_admin_notice' );
