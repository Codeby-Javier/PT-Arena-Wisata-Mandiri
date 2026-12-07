<?php
/**
 * Card grid plus pagination for the current query.
 *
 * Expects $fc_query (WP_Query) and optionally $fc_paged_param in scope.
 *
 * @package FreshConsultant
 */

$fc_query       = isset( $fc_query ) && $fc_query instanceof WP_Query ? $fc_query : $GLOBALS['wp_query'];
$fc_paged_param = isset( $fc_paged_param ) ? $fc_paged_param : 'paged';

if ( $fc_query->have_posts() ) :
	?>
	<div class="card-grid">
		<?php
		$fc_index = 0;
		while ( $fc_query->have_posts() ) :
			$fc_query->the_post();
			?>
			<div class="card-grid__item reveal" style="--reveal-delay: <?php echo (int) ( $fc_index % 3 ) * 80; ?>ms">
				<?php get_template_part( 'template-parts/card', 'pelatihan' ); ?>
			</div>
			<?php
			++$fc_index;
		endwhile;
		?>
	</div>

	<?php
	fc_pagination( $fc_query, array( $fc_paged_param => $fc_query->get( 'paged' ) ) );
else :
	?>
	<div class="empty-state">
		<h3><?php esc_html_e( 'Belum ada pelatihan yang cocok', 'fresh-consultant' ); ?></h3>
		<p><?php esc_html_e( 'Coba ubah kata kunci atau filter yang Anda pilih.', 'fresh-consultant' ); ?></p>
		<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>" data-filter-reset>
			<?php esc_html_e( 'Lihat semua pelatihan', 'fresh-consultant' ); ?>
		</a>
	</div>
	<?php
endif;

wp_reset_postdata();
