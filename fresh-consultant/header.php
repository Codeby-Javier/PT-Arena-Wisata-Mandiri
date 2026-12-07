<?php
/**
 * Site header.
 *
 * @package FreshConsultant
 */

$fc_company = fc_company();
$fc_overlay = fc_has_overlay_header();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Lewati ke konten', 'fresh-consultant' ); ?></a>

<header class="site-header<?php echo $fc_overlay ? ' site-header--overlay' : ''; ?>" data-header>
	<div class="site-header__bar">
		<div class="container site-header__inner">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $fc_company['name'] ); ?>">
				<img class="brand__logo brand__logo--dark" src="<?php echo esc_url( FC_URI . '/assets/img/logo.png' ); ?>" alt="" width="136" height="69" decoding="async">
				<img class="brand__logo brand__logo--light" src="<?php echo esc_url( FC_URI . '/assets/img/logo-white.png' ); ?>" alt="" width="136" height="69" decoding="async">
			</a>

			<nav class="primary-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Navigasi utama', 'fresh-consultant' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'primary-nav__list',
						'depth'          => 2,
						'fallback_cb'    => 'fc_primary_menu_fallback',
					)
				);
				?>

				<div class="primary-nav__mobile">
					<a class="btn btn--primary btn--block" href="<?php echo esc_url( fc_page_url( 'kontak' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
					<div class="primary-nav__contact">
						<a href="tel:<?php echo esc_attr( $fc_company['phone_href'] ); ?>">
							<?php echo fc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $fc_company['phone'] ); ?></span>
						</a>
						<a href="mailto:<?php echo esc_attr( $fc_company['email'] ); ?>">
							<?php echo fc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $fc_company['email'] ); ?></span>
						</a>
					</div>
				</div>
			</nav>

			<div class="site-header__actions">
				<button class="icon-btn" type="button" data-search-toggle aria-expanded="false" aria-controls="site-search">
					<?php echo fc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></span>
				</button>

				<a class="btn btn--primary btn--sm site-header__cta" href="<?php echo esc_url( fc_page_url( 'kontak' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>

				<button class="burger" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav">
					<span class="burger__box" aria-hidden="true"><span></span><span></span><span></span></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Buka menu', 'fresh-consultant' ); ?></span>
				</button>
			</div>
		</div>
	</div>

	<div class="search-drawer" id="site-search" data-search-drawer hidden>
		<div class="container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<main id="main" class="site-main">
