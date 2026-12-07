<?php
/**
 * Article card.
 *
 * @package FreshConsultant
 */

$fc_thumb = get_the_post_thumbnail_url( get_the_ID(), 'fc-wide' );
?>
<article class="post-card reveal">
	<a class="post-card__link" href="<?php the_permalink(); ?>">
		<?php if ( $fc_thumb ) : ?>
			<span class="post-card__media">
				<img src="<?php echo esc_url( $fc_thumb ); ?>" alt="" width="600" height="400" loading="lazy" decoding="async">
			</span>
		<?php endif; ?>
		<span class="post-card__body">
			<span class="post-card__date"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span>
			<span class="post-card__title"><?php the_title(); ?></span>
			<span class="post-card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></span>
			<span class="post-card__more"><?php esc_html_e( 'Baca selengkapnya', 'fresh-consultant' ); ?><?php echo fc_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</span>
	</a>
</article>
