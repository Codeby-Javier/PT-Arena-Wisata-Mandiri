<?php
/**
 * Site footer.
 *
 * @package FreshConsultant
 */

$fc_company  = fc_company();
$fc_year     = gmdate( 'Y' );
$fc_socials  = fc_socials();
$fc_badges   = array(
	array( 'file' => 'badge-alp3k.png', 'alt' => 'ALP3K Indonesia', 'w' => 150, 'h' => 51 ),
	array( 'file' => 'badge-iso-1.png', 'alt' => 'ISO 9001', 'w' => 50, 'h' => 49 ),
	array( 'file' => 'badge-iso-2.png', 'alt' => 'ISO 45001', 'w' => 50, 'h' => 49 ),
);
?>
</main>

<section class="footer-cta">
	<div class="container footer-cta__inner">
		<div class="footer-cta__copy reveal">
			<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Mulai sekarang', 'fresh-consultant' ); ?></span>
			<h2><?php esc_html_e( 'Siapkan tim Anda untuk tantangan berikutnya', 'fresh-consultant' ); ?></h2>
			<p><?php esc_html_e( 'Konsultasikan kebutuhan pelatihan dan sertifikasi perusahaan Anda bersama tim kami.', 'fresh-consultant' ); ?></p>
		</div>
		<div class="footer-cta__actions reveal">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( fc_registration_url() ); ?>"><?php esc_html_e( 'Daftar Pelatihan', 'fresh-consultant' ); ?><?php echo fc_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<a class="btn btn--ghost-light btn--lg" href="<?php echo esc_url( fc_page_url( 'kontak' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
		</div>
	</div>
</section>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div class="site-footer__brand">
				<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img src="<?php echo esc_url( FC_URI . '/assets/img/logo-white.png' ); ?>" alt="<?php echo esc_attr( $fc_company['name'] ); ?>" width="136" height="69" loading="lazy" decoding="async">
				</a>
				<h2 class="site-footer__company"><?php echo esc_html( $fc_company['name'] ); ?></h2>
				<p class="site-footer__address"><?php echo esc_html( $fc_company['address'] ); ?></p>

				<div class="site-footer__badges">
					<div class="badge-group">
						<span class="badge-group__label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
						<img src="<?php echo esc_url( FC_URI . '/assets/img/' . $fc_badges[0]['file'] ); ?>" alt="<?php echo esc_attr( $fc_badges[0]['alt'] ); ?>" width="<?php echo (int) $fc_badges[0]['w']; ?>" height="<?php echo (int) $fc_badges[0]['h']; ?>" loading="lazy" decoding="async">
					</div>
					<div class="badge-group">
						<span class="badge-group__label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
						<div class="badge-group__row">
							<img src="<?php echo esc_url( FC_URI . '/assets/img/' . $fc_badges[1]['file'] ); ?>" alt="<?php echo esc_attr( $fc_badges[1]['alt'] ); ?>" width="<?php echo (int) $fc_badges[1]['w']; ?>" height="<?php echo (int) $fc_badges[1]['h']; ?>" loading="lazy" decoding="async">
							<img src="<?php echo esc_url( FC_URI . '/assets/img/' . $fc_badges[2]['file'] ); ?>" alt="<?php echo esc_attr( $fc_badges[2]['alt'] ); ?>" width="<?php echo (int) $fc_badges[2]['w']; ?>" height="<?php echo (int) $fc_badges[2]['h']; ?>" loading="lazy" decoding="async">
						</div>
					</div>
				</div>
			</div>

			<div class="site-footer__nav">
				<h2 class="site-footer__title"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'depth'          => 1,
						'fallback_cb'    => 'fc_footer_menu_fallback',
					)
				);
				?>
			</div>

			<div class="site-footer__help">
				<h2 class="site-footer__title"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>
				<ul class="footer-contact">
					<li>
						<span class="footer-contact__icon"><?php echo fc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span>
							<span class="footer-contact__label"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></span>
							<a href="tel:<?php echo esc_attr( $fc_company['phone_href'] ); ?>"><?php echo esc_html( $fc_company['phone'] ); ?></a>
						</span>
					</li>
					<li>
						<span class="footer-contact__icon"><?php echo fc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span>
							<span class="footer-contact__label"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></span>
							<a href="mailto:<?php echo esc_attr( $fc_company['email'] ); ?>"><?php echo esc_html( $fc_company['email'] ); ?></a>
						</span>
					</li>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p class="site-footer__copy"><?php printf( esc_html__( 'Copyright %1$s. %2$s', 'fresh-consultant' ), esc_html( $fc_year ), esc_html( $fc_company['name'] ) ); ?></p>
			<ul class="social-list">
				<?php foreach ( $fc_socials as $network => $profile ) : ?>
					<li>
						<a href="<?php echo esc_url( $profile['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<img
								src="<?php echo esc_url( FC_URI . '/assets/img/social-' . $network . '.png' ); ?>"
								alt=""
								width="38"
								height="38"
								loading="lazy"
								decoding="async"
							>
							<span class="screen-reader-text"><?php echo esc_html( $profile['label'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</footer>

<div class="toast" data-toast role="status" aria-live="polite" hidden>
	<span class="toast__icon" data-toast-icon><?php echo fc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<p class="toast__text" data-toast-text></p>
	<button class="toast__close" type="button" data-toast-close aria-label="<?php esc_attr_e( 'Tutup notifikasi', 'fresh-consultant' ); ?>"><?php echo fc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
</div>

<?php wp_footer(); ?>
</body>
</html>
