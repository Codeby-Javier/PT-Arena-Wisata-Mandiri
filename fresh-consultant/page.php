<?php
/**
 * Default page template.
 *
 * @package FreshConsultant
 */

get_header();
?>
<header class="page-hero">
	<div class="container">
		<h1 class="page-hero__title"><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="page-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</header>

<div class="container page-body">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article class="prose">
			<?php the_content(); ?>
		</article>
		<?php
	endwhile;
	?>

	<?php if ( is_page( 'kontak' ) ) : ?>
		<?php $fc_company = fc_company(); ?>
		<ul class="contact-cards">
			<li>
				<span class="contact-cards__icon"><?php echo fc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2><?php esc_html_e( 'Telepon', 'fresh-consultant' ); ?></h2>
				<a href="tel:<?php echo esc_attr( $fc_company['phone_href'] ); ?>"><?php echo esc_html( $fc_company['phone'] ); ?></a>
			</li>
			<li>
				<span class="contact-cards__icon"><?php echo fc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></h2>
				<a href="mailto:<?php echo esc_attr( $fc_company['email'] ); ?>"><?php echo esc_html( $fc_company['email'] ); ?></a>
			</li>
			<li>
				<span class="contact-cards__icon"><?php echo fc_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2><?php esc_html_e( 'Alamat', 'fresh-consultant' ); ?></h2>
				<p><?php echo esc_html( $fc_company['address'] ); ?></p>
			</li>
		</ul>
	<?php endif; ?>
</div>

<?php
get_footer();
