<?php
/**
 * Blog index used for the Artikel page.
 *
 * @package FreshConsultant
 */

get_header();
?>
<header class="page-hero">
	<div class="container">
		<h1 class="page-hero__title"><?php echo esc_html( get_the_archive_title() ? wp_strip_all_tags( get_the_archive_title() ) : __( 'Artikel', 'fresh-consultant' ) ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Catatan, panduan, dan pembaruan seputar keselamatan dan kompetensi kerja.', 'fresh-consultant' ); ?></p>
	</div>
</header>

<div class="container page-body">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post', 'card' );
			endwhile;
			?>
		</div>

		<?php fc_pagination(); ?>
	<?php else : ?>
		<div class="empty-state">
			<h3><?php esc_html_e( 'Belum ada artikel', 'fresh-consultant' ); ?></h3>
			<p><?php esc_html_e( 'Artikel akan tampil di sini setelah Anda menerbitkannya.', 'fresh-consultant' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
