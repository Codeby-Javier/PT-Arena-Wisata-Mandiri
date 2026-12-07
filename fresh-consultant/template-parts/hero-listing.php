<?php
/**
 * Listing hero.
 *
 * @package FreshConsultant
 */

?>
<section class="hero hero--listing">
	<div class="hero__media" aria-hidden="true">
		<img
			class="hero__image"
			src="<?php echo esc_url( FC_URI . '/assets/img/hero-listing.jpg' ); ?>"
			alt=""
			width="1800"
			height="1265"
			fetchpriority="high"
			decoding="async"
		>
		<span class="hero__scrim"></span>
	</div>

	<div class="container hero__inner">
		<span class="eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></span>
		<h1 class="hero__title">
			<?php esc_html_e( 'Kembangkan Kompetensi, Siapkan ', 'fresh-consultant' ); ?><br>
			<?php esc_html_e( 'Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?>
		</h1>
	</div>
</section>
