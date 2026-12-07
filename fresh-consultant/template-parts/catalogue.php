<?php
/**
 * Catalogue: search tools plus either filtered results or the two sections.
 *
 * @package FreshConsultant
 */

$fc_filters = fc_filter_values();
$fc_active  = ( '' !== $fc_filters['s'] || '' !== $fc_filters['kategori'] || '' !== $fc_filters['metode'] || '' !== $fc_filters['sertifikasi'] || '' !== $fc_filters['lokasi'] );
?>
<div class="catalogue">
	<div class="container catalogue__tools">
		<?php get_template_part( 'template-parts/search', 'filters' ); ?>
	</div>

	<div id="listing-results" data-listing-results aria-live="polite">
		<?php if ( $fc_active ) : ?>
			<?php include FC_DIR . '/template-parts/listing-fragment.php'; ?>
		<?php else : ?>
			<?php
			$fc_sections = array(
				array(
					'slug'  => 'sertifikasi',
					'title' => __( 'Sertifikasi', 'fresh-consultant' ),
					'param' => 'paged',
					'band'  => false,
				),
				array(
					'slug'  => 'non-sertifikasi',
					'title' => __( 'Non Sertifikasi', 'fresh-consultant' ),
					'param' => 'paged_non',
					'band'  => true,
				),
			);

			foreach ( $fc_sections as $fc_section ) :
				$fc_query = new WP_Query(
					array(
						'post_type'      => 'pelatihan',
						'post_status'    => 'publish',
						'posts_per_page' => 12,
						'paged'          => fc_current_paged( $fc_section['param'] ),
						'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
							array(
								'taxonomy' => 'sertifikasi',
								'field'    => 'slug',
								'terms'    => $fc_section['slug'],
							),
						),
					)
				);
				$fc_paged_param = $fc_section['param'];
				?>
				<section class="section section--catalogue<?php echo $fc_section['band'] ? ' section--tinted' : ''; ?>">
					<div class="container">
						<header class="section__head">
							<h2 class="section__title"><?php echo esc_html( $fc_section['title'] ); ?></h2>
						</header>

						<?php include FC_DIR . '/template-parts/listing-results.php'; ?>
					</div>
				</section>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</div>
