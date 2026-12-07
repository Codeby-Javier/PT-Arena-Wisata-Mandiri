<?php
/**
 * Single article.
 *
 * @package FreshConsultant
 */

get_header();

while ( have_posts() ) :
	the_post();
	$fc_thumb = get_the_post_thumbnail_url( get_the_ID(), 'fc-wide' );
	?>
	<article class="article">
		<header class="page-hero page-hero--article">
			<div class="container">
				<p class="article__meta"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></p>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
			</div>
		</header>

		<div class="container page-body">
			<?php if ( $fc_thumb ) : ?>
				<figure class="article__media">
					<img src="<?php echo esc_url( $fc_thumb ); ?>" alt="" width="1200" height="800" fetchpriority="high" decoding="async">
				</figure>
			<?php endif; ?>

			<div class="prose"><?php the_content(); ?></div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
