<?php
/**
 * Search form.
 *
 * @package FreshConsultant
 */

$fc_search_id = wp_unique_id( 'fc-search-' );
$fc_action    = get_post_type_archive_link( 'pelatihan' );
$fc_action    = $fc_action ? $fc_action : home_url( '/' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( $fc_action ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $fc_search_id ); ?>"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></label>
	<div class="search-form__field">
		<span class="search-form__icon"><?php echo fc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<input
			type="search"
			id="<?php echo esc_attr( $fc_search_id ); ?>"
			class="search-form__input"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
			autocomplete="off"
		>
		<input type="hidden" name="post_type" value="pelatihan">
		<button class="btn btn--primary search-form__submit" type="submit"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
	</div>
</form>
