<?php
/**
 * Inquiry form shown in the sticky sidebar of a training page.
 *
 * @package FreshConsultant
 */

$fc_training = (string) get_query_var( 'fc_form_training' );
$fc_pid      = (int) get_query_var( 'fc_form_pelatihan_id' );
?>
<form class="form-card" data-registration-form data-source="inquiry" novalidate>
	<h2 class="form-card__title"><?php esc_html_e( 'Daftar Pelatihan', 'fresh-consultant' ); ?></h2>
	<p class="form-card__note"><?php esc_html_e( 'Lengkapi data berikut, tim kami akan menghubungi Anda pada hari kerja yang sama.', 'fresh-consultant' ); ?></p>

	<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fc_nonce' ) ); ?>">
	<input type="hidden" name="source" value="inquiry">
	<input type="hidden" name="pelatihan_id" value="<?php echo esc_attr( (string) $fc_pid ); ?>">
	<input type="hidden" name="started" value="<?php echo esc_attr( (string) time() ); ?>">

	<div class="form-field" data-field="name">
		<label for="inq-name"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
		<input type="text" id="inq-name" name="name" autocomplete="name" required aria-describedby="inq-name-error">
		<p class="form-error" id="inq-name-error" data-error></p>
	</div>

	<div class="form-field" data-field="company">
		<label for="inq-company"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
		<input type="text" id="inq-company" name="company" autocomplete="organization" required aria-describedby="inq-company-error">
		<p class="form-error" id="inq-company-error" data-error></p>
	</div>

	<div class="form-field" data-field="email">
		<label for="inq-email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
		<input type="email" id="inq-email" name="email" autocomplete="email" required aria-describedby="inq-email-error">
		<p class="form-error" id="inq-email-error" data-error></p>
	</div>

	<div class="form-field" data-field="phone">
		<label for="inq-phone"><?php esc_html_e( 'No HP', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
		<input type="tel" id="inq-phone" name="phone" autocomplete="tel" inputmode="tel" required aria-describedby="inq-phone-error">
		<p class="form-error" id="inq-phone-error" data-error></p>
	</div>

	<div class="form-field" data-field="training">
		<label for="inq-training"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
		<input type="text" id="inq-training" name="training" value="<?php echo esc_attr( $fc_training ); ?>" required aria-describedby="inq-training-error">
		<p class="form-error" id="inq-training-error" data-error></p>
	</div>

	<div class="form-field" data-field="message">
		<label for="inq-message"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></label>
		<textarea id="inq-message" name="message" rows="3" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>" aria-describedby="inq-message-error"></textarea>
		<p class="form-error" id="inq-message-error" data-error></p>
	</div>

	<div class="hp-field" aria-hidden="true">
		<label for="inq-website"><?php esc_html_e( 'Website', 'fresh-consultant' ); ?></label>
		<input type="text" id="inq-website" name="fc_hp" tabindex="-1" autocomplete="off">
	</div>

	<button class="btn btn--primary btn--block" type="submit" data-submit><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></button>
</form>
