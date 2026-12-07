<?php
/**
 * Related trainings on the detail page.
 *
 * @package FreshConsultant
 */

$fc_related_id = (int) get_query_var( 'fc_related_id' );
$fc_terms      = $fc_related_id ? wp_get_post_terms( $fc_related_id, 'sertifikasi' ) : array();

$fc_args = array(
	'post_type'      => 'pelatihan',
	'post_status'    => 'publish',
	'posts_per_page' => 3,
	'post__not_in'   => array( $fc_related_id ),
	'orderby'        => 'rand',
	'no_found_rows'  => true,
);

if ( ! is_wp_error( $fc_terms ) && $fc_terms ) {
	$fc_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		array(
			'taxonomy' => 'sertifikasi',
			'field'    => 'term_id',
			'terms'    => wp_list_pluck( $fc_terms, 'term_id' ),
		),
	);
}

$fc_related = new WP_Query( $fc_args );

if ( ! $fc_related->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>
<section class="section section--tinted related">
	<div class="container">
		<header class="section__head">
			<h2 class="section__title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
		</header>

		<div class="card-grid card-grid--3">
			<?php
			$fc_index = 0;
			while ( $fc_related->have_posts() ) :
				$fc_related->the_post();
				?>
				<div class="card-grid__item reveal" style="--reveal-delay: <?php echo (int) $fc_index * 80; ?>ms">
					<?php get_template_part( 'template-parts/card', 'pelatihan' ); ?>
				</div>
				<?php
				++$fc_index;
			endwhile;
			?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
