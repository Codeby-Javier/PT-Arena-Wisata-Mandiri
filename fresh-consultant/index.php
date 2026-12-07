<?php
/**
 * Fallback template.
 *
 * @package FreshConsultant
 */

get_header();
?>
<header class="page-hero">
	<div class="container">
		<h1 class="page-hero__title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} else {
				esc_html_e( 'Artikel', 'fresh-consultant' );
			}
			?>
		</h1>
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
			<h3><?php esc_html_e( 'Belum ada konten', 'fresh-consultant' ); ?></h3>
			<p><?php esc_html_e( 'Silakan tambahkan konten melalui dashboard WordPress.', 'fresh-consultant' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
