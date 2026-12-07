<?php
/**
 * Search results.
 *
 * @package FreshConsultant
 */

get_header();
?>
<header class="page-hero">
	<div class="container">
		<h1 class="page-hero__title">
			<?php
			printf(
				/* translators: %s: search term */
				esc_html__( 'Hasil pencarian: %s', 'fresh-consultant' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p class="page-hero__lead">
			<?php
			printf(
				/* translators: %d: number of results */
				esc_html__( '%d hasil ditemukan', 'fresh-consultant' ),
				(int) $GLOBALS['wp_query']->found_posts
			);
			?>
		</p>
	</div>
</header>

<div class="container page-body">
	<div class="catalogue__tools">
		<?php get_search_form(); ?>
	</div>

	<?php
	$fc_query = $GLOBALS['wp_query'];
	include FC_DIR . '/template-parts/listing-results.php';
	?>
</div>

<?php
get_footer();
