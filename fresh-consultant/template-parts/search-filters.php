<?php
/**
 * Search field and filter chips.
 *
 * @package FreshConsultant
 */

$fc_filters = fc_filter_values();
$fc_action  = get_post_type_archive_link( 'pelatihan' );
$fc_action  = $fc_action ? $fc_action : home_url( '/pelatihan/' );

$fc_selects = array(
	'kategori'    => array( 'label' => __( 'Kategori', 'fresh-consultant' ), 'taxonomy' => 'kategori' ),
	'metode'      => array( 'label' => __( 'Metode', 'fresh-consultant' ), 'taxonomy' => 'metode' ),
	'sertifikasi' => array( 'label' => __( 'Sertifikasi', 'fresh-consultant' ), 'taxonomy' => 'sertifikasi' ),
	'lokasi'      => array( 'label' => __( 'Lokasi', 'fresh-consultant' ), 'taxonomy' => 'lokasi' ),
);

$fc_orders = array(
	''         => __( 'Urutkan', 'fresh-consultant' ),
	'date'     => __( 'Terbaru', 'fresh-consultant' ),
	'date_asc' => __( 'Terlama', 'fresh-consultant' ),
	'title'    => __( 'Nama A - Z', 'fresh-consultant' ),
);
?>
<div class="catalogue-tools">
	<div class="catalogue-tools__search">
		<?php get_search_form(); ?>
	</div>

	<form class="filters" method="get" action="<?php echo esc_url( $fc_action ); ?>" data-filter-form>
		<?php if ( '' !== $fc_filters['s'] ) : ?>
			<input type="hidden" name="s" value="<?php echo esc_attr( $fc_filters['s'] ); ?>">
		<?php endif; ?>

		<div class="filters__row">
			<?php foreach ( $fc_selects as $fc_key => $fc_config ) : ?>
				<?php
				$fc_terms = get_terms(
					array(
						'taxonomy'   => $fc_config['taxonomy'],
						'hide_empty' => true,
					)
				);
				if ( is_wp_error( $fc_terms ) ) {
					$fc_terms = array();
				}
				?>
				<div class="pill-select">
					<label class="screen-reader-text" for="filter-<?php echo esc_attr( $fc_key ); ?>"><?php echo esc_html( $fc_config['label'] ); ?></label>
					<select id="filter-<?php echo esc_attr( $fc_key ); ?>" name="<?php echo esc_attr( $fc_key ); ?>" data-filter>
						<option value=""><?php echo esc_html( $fc_config['label'] ); ?></option>
						<?php foreach ( $fc_terms as $fc_term ) : ?>
							<option value="<?php echo esc_attr( $fc_term->slug ); ?>" <?php selected( $fc_filters[ $fc_key ], $fc_term->slug ); ?>>
								<?php echo esc_html( $fc_term->name ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php echo fc_icon( 'chevron-down', 'pill-select__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endforeach; ?>

			<div class="pill-select">
				<label class="screen-reader-text" for="filter-order"><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></label>
				<select id="filter-order" name="order" data-filter>
					<?php foreach ( $fc_orders as $fc_value => $fc_label ) : ?>
						<option value="<?php echo esc_attr( $fc_value ); ?>" <?php selected( $fc_filters['order'], $fc_value ); ?>><?php echo esc_html( $fc_label ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php echo fc_icon( 'chevron-down', 'pill-select__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<noscript>
				<button class="btn btn--primary btn--sm" type="submit"><?php esc_html_e( 'Terapkan', 'fresh-consultant' ); ?></button>
			</noscript>
		</div>
	</form>
</div>
