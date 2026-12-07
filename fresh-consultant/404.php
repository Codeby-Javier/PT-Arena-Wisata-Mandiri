<?php
/**
 * 404.
 *
 * @package FreshConsultant
 */

get_header();
?>
<header class="page-hero">
	<div class="container">
		<p class="eyebrow">404</p>
		<h1 class="page-hero__title"><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Tautan yang Anda buka mungkin sudah dipindahkan atau tidak pernah ada.', 'fresh-consultant' ); ?></p>
	</div>
</header>

<div class="container page-body">
	<div class="empty-state">
		<p><?php esc_html_e( 'Coba mulai dari katalog pelatihan atau gunakan pencarian di bawah ini.', 'fresh-consultant' ); ?></p>
		<a class="btn btn--primary" href="<?php echo esc_url( (string) get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat semua pelatihan', 'fresh-consultant' ); ?></a>
		<div class="catalogue__tools">
			<?php get_search_form(); ?>
		</div>
	</div>
</div>

<?php
get_footer();
