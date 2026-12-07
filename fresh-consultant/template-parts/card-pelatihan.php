<?php
/**
 * Training card used by the catalogue, related list and search results.
 *
 * @package FreshConsultant
 */

$fc_id      = get_the_ID();
$fc_badge   = fc_term_name( 'metode', $fc_id );
$fc_meta    = array_filter( array( fc_term_name( 'kategori', $fc_id ), fc_term_name( 'lokasi', $fc_id ) ) );
$fc_date    = fc_date_range( fc_get_meta( 'start_date', $fc_id ), fc_get_meta( 'end_date', $fc_id ) );
$fc_thumb   = get_the_post_thumbnail_url( $fc_id, 'fc-card' );
?>
<article class="card-pelatihan">
	<a class="card-pelatihan__link" href="<?php the_permalink(); ?>">
		<span class="card-pelatihan__media">
			<?php if ( $fc_thumb ) : ?>
				<img src="<?php echo esc_url( $fc_thumb ); ?>" alt="" width="200" height="200" loading="lazy" decoding="async">
			<?php endif; ?>
			<?php if ( $fc_badge ) : ?>
				<span class="badge"><?php echo esc_html( $fc_badge ); ?></span>
			<?php endif; ?>
		</span>

		<span class="card-pelatihan__body">
			<span class="card-pelatihan__title"><?php the_title(); ?></span>

			<?php if ( $fc_meta ) : ?>
				<span class="card-pelatihan__meta"><?php echo esc_html( implode( ' | ', $fc_meta ) ); ?></span>
			<?php endif; ?>

			<?php if ( $fc_date ) : ?>
				<span class="card-pelatihan__date">
					<?php echo fc_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo esc_html( $fc_date ); ?>
				</span>
			<?php endif; ?>
		</span>
	</a>
</article>
