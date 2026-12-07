<?php
/**
 * Filtered results fragment, also returned by the AJAX filter endpoint.
 *
 * @package FreshConsultant
 */

$fc_query       = fc_pelatihan_query( array( 'paged' => fc_current_paged() ) );
$fc_paged_param = 'paged';
?>
<section class="section section--catalogue">
	<div class="container">
		<header class="section__head">
			<h2 class="section__title"><?php esc_html_e( 'Hasil Pencarian', 'fresh-consultant' ); ?></h2>
			<p class="section__note">
				<?php
				printf(
					/* translators: %d: number of trainings */
					esc_html( _n( '%d pelatihan ditemukan', '%d pelatihan ditemukan', (int) $fc_query->found_posts, 'fresh-consultant' ) ),
					(int) $fc_query->found_posts
				);
				?>
			</p>
			<a class="link-reset" href="<?php echo esc_url( (string) get_post_type_archive_link( 'pelatihan' ) ); ?>" data-filter-reset>
				<?php esc_html_e( 'Atur ulang filter', 'fresh-consultant' ); ?>
			</a>
		</header>

		<?php include FC_DIR . '/template-parts/listing-results.php'; ?>
	</div>
</section>
