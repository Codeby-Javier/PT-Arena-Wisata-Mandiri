<?php
/**
 * Single training.
 *
 * @package FreshConsultant
 */

get_header();

$fc_id        = get_the_ID();
$fc_highlight = fc_get_meta( 'highlight', $fc_id );
$fc_subtitle  = fc_get_meta( 'subtitle', $fc_id );
$fc_duration  = fc_get_meta( 'duration_label', $fc_id );
$fc_method    = fc_term_name( 'metode', $fc_id );
$fc_location  = fc_term_name( 'lokasi', $fc_id );
$fc_video     = fc_get_meta( 'featured_video', $fc_id );
$fc_enabled   = '1' === fc_get_meta( 'registration_enabled', $fc_id );
$fc_date      = $fc_duration ? $fc_duration : fc_date_range( fc_get_meta( 'start_date', $fc_id ), fc_get_meta( 'end_date', $fc_id ) );
$fc_modules   = fc_get_meta( 'modules', $fc_id );
$fc_schedule  = fc_get_meta( 'schedule', $fc_id );
$fc_image     = get_the_post_thumbnail_url( $fc_id, 'fc-wide' );

$fc_lists = array(
	'persyaratan' => array(
		'title' => __( 'Persyaratan Peserta', 'fresh-consultant' ),
		'items' => fc_lines( fc_get_meta( 'requirements', $fc_id ) ),
	),
	'fasilitas'   => array(
		'title' => __( 'Fasilitas', 'fresh-consultant' ),
		'items' => fc_lines( fc_get_meta( 'facilities', $fc_id ) ),
	),
	'metode'      => array(
		'title' => __( 'Training Method', 'fresh-consultant' ),
		'items' => fc_lines( fc_get_meta( 'training_methods', $fc_id ) ),
	),
);

$fc_tabs = array(
	'overview'    => __( 'Overview', 'fresh-consultant' ),
	'kurikulum'   => __( 'Kurikulum', 'fresh-consultant' ),
	'persyaratan' => __( 'Persyaratan', 'fresh-consultant' ),
	'fasilitas'   => __( 'Fasilitas', 'fresh-consultant' ),
	'metode'      => __( 'Training Method', 'fresh-consultant' ),
	'jadwal'      => __( 'Jadwal', 'fresh-consultant' ),
);
?>

<div class="detail">
	<div class="container">
		<section class="detail-hero">
			<div class="detail-hero__content">
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'fresh-consultant' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( (string) get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></a>
				</nav>

				<h1 class="detail-hero__title"><?php the_title(); ?></h1>

				<?php if ( $fc_subtitle ) : ?>
					<p class="detail-hero__subtitle"><?php echo esc_html( $fc_subtitle ); ?></p>
				<?php endif; ?>

				<?php if ( $fc_highlight ) : ?>
					<p class="info-pill">
						<?php echo fc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $fc_highlight ); ?>
					</p>
				<?php endif; ?>

				<div class="detail-hero__actions">
					<?php if ( $fc_enabled ) : ?>
						<a class="btn btn--primary btn--lg" href="<?php echo esc_url( fc_registration_url( $fc_id ) ); ?>"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></a>
					<?php endif; ?>
					<?php if ( $fc_video ) : ?>
						<button class="btn btn--ghost" type="button" data-video="<?php echo esc_url( $fc_video ); ?>"><?php esc_html_e( 'Lihat video', 'fresh-consultant' ); ?></button>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $fc_image ) : ?>
				<div class="detail-hero__media">
					<img src="<?php echo esc_url( $fc_image ); ?>" alt="" width="1200" height="800" fetchpriority="high" decoding="async">
				</div>
			<?php endif; ?>
		</section>

		<ul class="meta-bar">
			<?php if ( $fc_date ) : ?>
				<li>
					<span class="meta-bar__icon"><?php echo fc_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span>
						<span class="meta-bar__label"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></span>
						<strong><?php echo esc_html( $fc_date ); ?></strong>
					</span>
				</li>
			<?php endif; ?>
			<?php if ( $fc_method ) : ?>
				<li>
					<span class="meta-bar__icon"><?php echo fc_icon( 'monitor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span>
						<span class="meta-bar__label"><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></span>
						<strong><?php echo esc_html( $fc_method ); ?></strong>
					</span>
				</li>
			<?php endif; ?>
			<?php if ( $fc_location ) : ?>
				<li>
					<span class="meta-bar__icon"><?php echo fc_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span>
						<span class="meta-bar__label"><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></span>
						<strong><?php echo esc_html( $fc_location ); ?></strong>
					</span>
				</li>
			<?php endif; ?>
		</ul>

		<div class="detail-layout">
			<div class="detail-main" data-tabs>
				<div class="tabs" role="tablist" aria-label="<?php esc_attr_e( 'Informasi pelatihan', 'fresh-consultant' ); ?>">
					<?php
					$fc_first = true;
					foreach ( $fc_tabs as $fc_key => $fc_label ) :
						?>
						<button
							class="tabs__button<?php echo $fc_first ? ' is-active' : ''; ?>"
							type="button"
							role="tab"
							id="tab-<?php echo esc_attr( $fc_key ); ?>"
							aria-controls="panel-<?php echo esc_attr( $fc_key ); ?>"
							aria-selected="<?php echo $fc_first ? 'true' : 'false'; ?>"
							data-tab="<?php echo esc_attr( $fc_key ); ?>"
						><?php echo esc_html( $fc_label ); ?></button>
						<?php
						$fc_first = false;
					endforeach;
					?>
					<span class="tabs__indicator" data-tab-indicator aria-hidden="true"></span>
				</div>

				<div class="tab-panels">
					<section class="tab-panel is-active" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview" tabindex="0" data-panel="overview">
						<h2 class="panel-title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
						<div class="prose"><?php the_content(); ?></div>
					</section>

					<section class="tab-panel" id="panel-kurikulum" role="tabpanel" aria-labelledby="tab-kurikulum" tabindex="0" data-panel="kurikulum">
						<h2 class="panel-title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
						<?php if ( ! empty( $fc_modules ) ) : ?>
							<div class="accordion">
								<?php foreach ( $fc_modules as $fc_group_index => $fc_group ) : ?>
									<?php $fc_group_title = isset( $fc_group['title'] ) ? $fc_group['title'] : __( 'Kelompok modul', 'fresh-consultant' ); ?>
									<details class="accordion__item" <?php echo 0 === $fc_group_index ? 'open' : ''; ?>>
										<summary class="accordion__summary">
											<span><?php echo esc_html( $fc_group_title ); ?></span>
											<?php echo fc_icon( 'chevron-down', 'accordion__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</summary>
										<div class="accordion__content">
											<ul class="check-list check-list--plain">
												<?php foreach ( $fc_group['items'] as $fc_item ) : ?>
													<li>
														<?php echo fc_icon( 'check', 'check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
														<span><?php echo esc_html( $fc_item['text'] ); ?></span>
														<?php if ( ! empty( $fc_item['jp'] ) ) : ?>
															<span class="check-list__jp">(<?php echo esc_html( $fc_item['jp'] ); ?> JP)</span>
														<?php endif; ?>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>
									</details>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<p class="empty-note"><?php esc_html_e( 'Kurikulum belum ditambahkan.', 'fresh-consultant' ); ?></p>
						<?php endif; ?>
					</section>

					<?php foreach ( $fc_lists as $fc_key => $fc_list ) : ?>
						<section class="tab-panel" id="panel-<?php echo esc_attr( $fc_key ); ?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $fc_key ); ?>" tabindex="0" data-panel="<?php echo esc_attr( $fc_key ); ?>">
							<h2 class="panel-title"><?php echo esc_html( $fc_list['title'] ); ?></h2>
							<?php if ( ! empty( $fc_list['items'] ) ) : ?>
								<ul class="check-list">
									<?php foreach ( $fc_list['items'] as $fc_item ) : ?>
										<li>
											<?php echo fc_icon( 'check', 'check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $fc_item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php else : ?>
								<p class="empty-note"><?php esc_html_e( 'Informasi belum ditambahkan.', 'fresh-consultant' ); ?></p>
							<?php endif; ?>
						</section>
					<?php endforeach; ?>

					<section class="tab-panel" id="panel-jadwal" role="tabpanel" aria-labelledby="tab-jadwal" tabindex="0" data-panel="jadwal">
						<h2 class="panel-title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
						<?php if ( ! empty( $fc_schedule ) ) : ?>
							<div class="table-wrap">
								<table class="schedule-table">
									<thead>
										<tr>
											<th scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Aksi', 'fresh-consultant' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $fc_schedule as $fc_row ) : ?>
											<tr>
												<td data-label="<?php esc_attr_e( 'Tanggal', 'fresh-consultant' ); ?>"><?php echo esc_html( $fc_row['range'] ); ?></td>
												<td data-label="<?php esc_attr_e( 'Tempat', 'fresh-consultant' ); ?>"><?php echo esc_html( $fc_row['place'] ? $fc_row['place'] : '-' ); ?></td>
												<td data-label="<?php esc_attr_e( 'Aksi', 'fresh-consultant' ); ?>">
													<?php $fc_row_url = $fc_row['url'] ? $fc_row['url'] : fc_registration_url( $fc_id ); ?>
													<a class="schedule-table__action" href="<?php echo esc_url( $fc_row_url ); ?>"><?php esc_html_e( 'Daftar', 'fresh-consultant' ); ?></a>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						<?php else : ?>
							<p class="empty-note"><?php esc_html_e( 'Belum ada jadwal. Hubungi kami untuk jadwal terdekat.', 'fresh-consultant' ); ?></p>
						<?php endif; ?>
					</section>
				</div>
			</div>

			<aside class="detail-side">
				<?php
				$fc_pelatihan_title = get_the_title();
				$fc_pelatihan_id    = $fc_id;
				set_query_var( 'fc_form_training', $fc_pelatihan_title );
				set_query_var( 'fc_form_pelatihan_id', $fc_pelatihan_id );
				get_template_part( 'template-parts/inquiry', 'form' );
				?>
			</aside>
		</div>
	</div>

	<?php
	set_query_var( 'fc_related_id', $fc_id );
	get_template_part( 'template-parts/related', 'pelatihan' );
	?>
</div>

<?php
get_footer();
