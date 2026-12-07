<?php
/**
 * Reusable markup helpers.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Static company details used across the footer and contact blocks.
 *
 * @return array
 */
function fc_company() {
	return array(
		'name'       => 'PT FRESH GALANG MANDIRI',
		'address'    => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'phone'      => '(0274) 422-1986',
		'phone_href' => '+622744221986',
		'email'      => 'fresh_consultant@yahoo.com',
	);
}

/**
 * Permalink for a page slug with a sensible fallback before pages exist.
 *
 * @param string $slug Page slug.
 * @return string
 */
function fc_page_url( $slug ) {
	static $cache = array();

	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}

	$page = get_page_by_path( $slug );
	$url  = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );

	$cache[ $slug ] = $url;

	return $url;
}

/**
 * Inline SVG icon set. Decorative by default; pass a label to announce it.
 *
 * @param string $name  Icon key.
 * @param string $class Extra class names.
 * @return string
 */
function fc_icon( $name, $class = '' ) {
	$paths = array(
		'search'        => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/>',
		'map-pin'       => '<path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'monitor'       => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
		'phone'         => '<path d="M6 3h3l2 5-2.5 1.5a12 12 0 0 0 6 6L16 13l5 2v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4 5.2A2 2 0 0 1 6 3Z"/>',
		'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'check'         => '<path d="m4 12 5 5L20 6"/>',
		'info'          => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
		'arrow-left'    => '<path d="m15 6-6 6 6 6"/>',
		'arrow-right'   => '<path d="m9 6 6 6-6 6"/>',
		'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'         => '<path d="m6 6 12 12M18 6 6 18"/>',
		'users'         => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 5.5a3.5 3.5 0 0 1 0 7M17 14.2a6.5 6.5 0 0 1 4.5 5.8"/>',
		'whatsapp'      => '<path d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3Z"/><path d="M8.5 9.5c0 3 2.5 5.5 5.5 5.5"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$classes = 'icon' . ( $class ? ' ' . $class : '' );

	return '<svg class="' . esc_attr( $classes ) . '" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Primary menu fallback so the theme is usable before a menu is assigned.
 *
 * @param array $args wp_nav_menu arguments.
 */
function fc_primary_menu_fallback( $args ) {
	$items = array(
		array( 'label' => __( 'Beranda', 'fresh-consultant' ), 'url' => home_url( '/' ) ),
		array( 'label' => __( 'Tentang Kami', 'fresh-consultant' ), 'url' => fc_page_url( 'tentang-kami' ) ),
		array(
			'label'    => __( 'Pelatihan', 'fresh-consultant' ),
			'url'      => get_post_type_archive_link( 'pelatihan' ),
			'children' => array(
				array( 'label' => __( 'Sertifikasi', 'fresh-consultant' ), 'url' => fc_term_link( 'sertifikasi', 'sertifikasi' ) ),
				array( 'label' => __( 'Non Sertifikasi', 'fresh-consultant' ), 'url' => fc_term_link( 'sertifikasi', 'non-sertifikasi' ) ),
			),
		),
		array( 'label' => __( 'Artikel', 'fresh-consultant' ), 'url' => fc_page_url( 'artikel' ) ),
		array( 'label' => __( 'Aktivitas', 'fresh-consultant' ), 'url' => fc_page_url( 'aktivitas' ) ),
		array( 'label' => __( 'Kontak', 'fresh-consultant' ), 'url' => fc_page_url( 'kontak' ) ),
	);

	echo '<ul class="primary-nav__list">';
	foreach ( $items as $item ) {
		$has_children = ! empty( $item['children'] );
		printf(
			'<li class="menu-item%s"><a href="%s">%s%s</a>',
			$has_children ? ' menu-item-has-children' : '',
			esc_url( (string) $item['url'] ),
			esc_html( $item['label'] ),
			$has_children ? fc_icon( 'chevron-down', 'menu-item__caret' ) : ''
		);
		if ( $has_children ) {
			echo '<ul class="sub-menu">';
			foreach ( $item['children'] as $child ) {
				printf(
					'<li class="menu-item"><a href="%s">%s</a></li>',
					esc_url( (string) $child['url'] ),
					esc_html( $child['label'] )
				);
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Footer menu fallback.
 *
 * @param array $args wp_nav_menu arguments.
 */
function fc_footer_menu_fallback( $args ) {
	$items = array(
		array( __( 'Beranda', 'fresh-consultant' ), home_url( '/' ) ),
		array( __( 'Tentang Kami', 'fresh-consultant' ), fc_page_url( 'tentang-kami' ) ),
		array( __( 'Kontak', 'fresh-consultant' ), fc_page_url( 'kontak' ) ),
		array( __( 'Artikel', 'fresh-consultant' ), fc_page_url( 'artikel' ) ),
		array( __( 'Aktivitas', 'fresh-consultant' ), fc_page_url( 'aktivitas' ) ),
	);

	echo '<ul class="footer-menu">';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item[1] ), esc_html( $item[0] ) );
	}
	echo '</ul>';
}

/**
 * Term link by slug with a safe fallback.
 *
 * @param string $taxonomy Taxonomy name.
 * @param string $slug     Term slug.
 * @return string
 */
function fc_term_link( $taxonomy, $slug ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term && ! is_wp_error( $term ) ) {
		return (string) get_term_link( $term );
	}
	return (string) get_post_type_archive_link( 'pelatihan' );
}

/**
 * Post meta with a default.
 *
 * @param string   $key     Meta key without prefix.
 * @param int|null $post_id Post ID.
 * @return mixed
 */
function fc_meta( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return get_post_meta( $post_id, '_pel_' . $key, true );
}

/**
 * Indonesian long date from an ISO string.
 *
 * @param string $value Date string.
 * @return string
 */
function fc_date( $value ) {
	if ( ! $value ) {
		return '';
	}

	$time = strtotime( $value );
	if ( ! $time ) {
		return '';
	}

	$months = array( 1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );

	return (int) gmdate( 'j', $time ) . ' ' . $months[ (int) gmdate( 'n', $time ) ] . ' ' . gmdate( 'Y', $time );
}

/**
 * Human readable training date, collapsing ranges inside one month.
 *
 * @param string $start Start date.
 * @param string $end   End date.
 * @return string
 */
function fc_date_range( $start, $end ) {
	$start_text = fc_date( $start );
	$end_text   = fc_date( $end );

	if ( ! $end_text || $start === $end ) {
		return $start_text;
	}

	$start_month = gmdate( 'n Y', strtotime( $start ) );
	$end_month   = gmdate( 'n Y', strtotime( $end ) );

	if ( $start_month === $end_month ) {
		return (int) gmdate( 'j', strtotime( $start ) ) . ' - ' . $end_text;
	}

	return $start_text . ' - ' . $end_text;
}

/**
 * Primary taxonomy term name for a training.
 *
 * @param string   $taxonomy Taxonomy.
 * @param int|null $post_id  Post ID.
 * @return string
 */
function fc_term_name( $taxonomy, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, $taxonomy );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	return $terms[0]->name;
}

/**
 * Sanitised filter values from the request.
 *
 * @return array
 */
function fc_filter_values() {
	$keys = array( 'kategori', 'metode', 'sertifikasi', 'lokasi', 'order' );

	$values = array();
	foreach ( $keys as $key ) {
		$raw          = isset( $_GET[ $key ] ) ? wp_unslash( $_GET[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$values[ $key ] = is_string( $raw ) ? sanitize_title( $raw ) : '';
	}

	$values['s'] = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	return $values;
}

/**
 * Build the training query from the current request.
 *
 * @param array $overrides Query overrides (e.g. sertifikasi, posts_per_page).
 * @return WP_Query
 */
function fc_pelatihan_query( $overrides = array() ) {
	$filters = fc_filter_values();
	$paged   = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( $filters['s'] ) {
		$args['s'] = $filters['s'];
	}

	$tax_query = array();
	foreach ( array( 'kategori', 'metode', 'sertifikasi', 'lokasi' ) as $taxonomy ) {
		if ( ! empty( $filters[ $taxonomy ] ) ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $filters[ $taxonomy ],
			);
		}
	}

	if ( $tax_query ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	}

	if ( 'title' === $filters['order'] ) {
		$args['orderby'] = 'title';
		$args['order']   = 'ASC';
	} elseif ( 'date_asc' === $filters['order'] ) {
		$args['order'] = 'ASC';
	}

	$args = array_merge( $args, $overrides );

	if ( isset( $overrides['paged'] ) ) {
		$args['paged'] = (int) $overrides['paged'];
	}

	return new WP_Query( $args );
}

/**
 * Current page for the catalogue, whether it comes from a query var or a
 * paginated section parameter.
 *
 * @param string $param Request key holding the page number.
 * @return int
 */
function fc_current_paged( $param = 'paged' ) {
	$value = isset( $_GET[ $param ] ) ? absint( wp_unslash( $_GET[ $param ] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! $value && 'paged' === $param ) {
		$value = (int) get_query_var( 'paged' );
	}

	return max( 1, $value );
}

/**
 * Pagination markup. Every page links to the catalogue with the active filters
 * preserved so a filtered view never loses its state.
 *
 * @param WP_Query|null $query Query to paginate.
 * @param array         $extra Extra query args, e.g. the section page parameter.
 */
function fc_pagination( $query = null, $extra = array() ) {
	$query = $query ? $query : $GLOBALS['wp_query'];

	if ( $query->max_num_pages < 2 ) {
		return;
	}

	$filters = fc_filter_values();
	$extra   = array_merge( $filters, $extra );

	$link_args = array();
	$page_key  = 'paged';
	if ( isset( $extra['paged'] ) ) {
		unset( $extra['paged'] );
		$page_key = 'paged';
	}
	if ( isset( $extra['paged_non'] ) ) {
		unset( $extra['paged_non'] );
		$page_key = 'paged_non';
	}

	foreach ( $extra as $key => $value ) {
		if ( '' !== $value && null !== $value ) {
			$link_args[ $key ] = $value;
		}
	}

	$base = get_post_type_archive_link( 'pelatihan' );
	$base = $base ? $base : home_url( '/pelatihan/' );

	if ( $link_args ) {
		$base = add_query_arg( $link_args, $base );
	}

	$separator = false !== strpos( $base, '?' ) ? '&' : '?';

	$current = (int) $query->get( 'paged' ) ? (int) $query->get( 'paged' ) : 1;

	$links = paginate_links(
		array(
			'total'     => (int) $query->max_num_pages,
			'current'   => max( 1, $current ),
			'type'      => 'array',
			'mid_size'  => 2,
			'base'      => $base . '%_%',
			'format'    => $separator . $page_key . '=%#%',
			'prev_text' => fc_icon( 'arrow-left' ) . '<span class="screen-reader-text">' . esc_html__( 'Sebelumnya', 'fresh-consultant' ) . '</span>',
			'next_text' => fc_icon( 'arrow-right' ) . '<span class="screen-reader-text">' . esc_html__( 'Berikutnya', 'fresh-consultant' ) . '</span>',
		)
	);

	if ( empty( $links ) ) {
		return;
	}

	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Navigasi halaman', 'fresh-consultant' ) . '"><ul class="pagination__list">';
	foreach ( $links as $link ) {
		echo '<li class="pagination__item">' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Registration URL, optionally pre-filled with a training.
 *
 * @param int $pelatihan_id Training ID.
 * @return string
 */
function fc_registration_url( $pelatihan_id = 0 ) {
	$url = fc_page_url( 'pendaftaran' );

	if ( $pelatihan_id ) {
		$url = add_query_arg( 'pelatihan', (int) $pelatihan_id, $url );
	}

	return $url;
}

/**
 * Social profiles rendered in the footer. Icons are cropped from the design
 * artwork so the brand marks stay authentic.
 *
 * @return array
 */
function fc_socials() {
	return array(
		'linkedin'  => array(
			'label' => 'LinkedIn',
			'url'   => 'https://www.linkedin.com/',
		),
		'instagram' => array(
			'label' => 'Instagram',
			'url'   => 'https://www.instagram.com/',
		),
		'facebook'  => array(
			'label' => 'Facebook',
			'url'   => 'https://www.facebook.com/',
		),
		'youtube'   => array(
			'label' => 'YouTube',
			'url'   => 'https://www.youtube.com/',
		),
		'tiktok'    => array(
			'label' => 'TikTok',
			'url'   => 'https://www.tiktok.com/',
		),
	);
}

/**
 * Whether the current view needs the transparent over-hero header.
 *
 * @return bool
 */
function fc_has_overlay_header() {
	return is_front_page() || is_post_type_archive( 'pelatihan' );
}
