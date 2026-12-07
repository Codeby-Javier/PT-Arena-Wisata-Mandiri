<?php
/**
 * Template Name: Pendaftaran
 *
 * Three step registration flow.
 *
 * @package FreshConsultant
 */

get_header();

$fc_prefill_id    = isset( $_GET['pelatihan'] ) ? absint( wp_unslash( $_GET['pelatihan'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$fc_prefill_title = $fc_prefill_id ? get_the_title( $fc_prefill_id ) : '';

$fc_steps = array(
	1 => __( 'Kebutuhan Pelatihan', 'fresh-consultant' ),
	2 => __( 'Data Kontak', 'fresh-consultant' ),
	3 => __( 'Konfirmasi', 'fresh-consultant' ),
);
?>
<div class="wizard-page">
	<div class="container">
		<div class="wizard">
			<aside class="wizard__aside">
				<div class="wizard__aside-inner">
					<h1 class="wizard__title"><?php esc_html_e( 'Pendaftaran', 'fresh-consultant' ); ?><br><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></h1>
					<p class="wizard__subtitle"><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
					<div class="wizard__art" aria-hidden="true">
						<img src="<?php echo esc_url( FC_URI . '/assets/img/worker.jpg' ); ?>" alt="" width="716" height="672" loading="lazy" decoding="async">
					</div>
				</div>
			</aside>

			<div class="wizard__body">
				<h2 class="wizard__heading"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

				<div class="wizard__progress" aria-hidden="true">
					<?php for ( $fc_seg = 1; $fc_seg <= 3; $fc_seg++ ) : ?>
						<span class="wizard__progress-seg<?php echo 1 === $fc_seg ? ' is-done' : ''; ?>" data-progress="<?php echo (int) $fc_seg; ?>"></span>
					<?php endfor; ?>
				</div>

				<div class="wizard__meta">
					<span class="wizard__step-label" data-step-label aria-live="polite">
						<?php
						printf(
							/* translators: %d: current step */
							esc_html__( 'Langkah %d dari 3', 'fresh-consultant' ),
							1
						);
						?>
					</span>
					<span class="wizard__step-name" data-step-name><?php echo esc_html( $fc_steps[1] ); ?></span>
				</div>

				<form class="wizard__form" data-registration-form data-source="wizard" data-wizard data-steps="<?php echo esc_attr( wp_json_encode( $fc_steps ) ); ?>" novalidate>
					<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fc_nonce' ) ); ?>">
					<input type="hidden" name="source" value="wizard">
					<input type="hidden" name="pelatihan_id" value="<?php echo esc_attr( (string) $fc_prefill_id ); ?>">
					<input type="hidden" name="started" value="<?php echo esc_attr( (string) time() ); ?>">

					<fieldset class="wizard-step is-active" data-step="1">
						<legend class="wizard-step__legend"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></legend>

						<div class="form-grid">
							<div class="form-field" data-field="training">
								<label for="wz-training"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
								<input type="text" id="wz-training" name="training" value="<?php echo esc_attr( $fc_prefill_title ); ?>" placeholder="<?php esc_attr_e( 'Masukan judul pelatihan', 'fresh-consultant' ); ?>" required aria-describedby="wz-training-error">
								<p class="form-error" id="wz-training-error" data-error></p>
							</div>

							<div class="form-field" data-field="participants">
								<label for="wz-participants"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
								<input type="number" id="wz-participants" name="participants" min="1" max="999" inputmode="numeric" placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>" required aria-describedby="wz-participants-error">
								<p class="form-error" id="wz-participants-error" data-error></p>
							</div>

							<div class="form-field form-field--full" data-field="company">
								<label for="wz-company"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
								<input type="text" id="wz-company" name="company" autocomplete="organization" placeholder="<?php esc_attr_e( 'Masukan nama perusahaan', 'fresh-consultant' ); ?>" required aria-describedby="wz-company-error">
								<p class="form-error" id="wz-company-error" data-error></p>
							</div>
						</div>

						<div class="wizard__footer">
							<button class="btn btn--primary" type="button" data-next>
								<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
								<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</fieldset>

					<fieldset class="wizard-step" data-step="2" hidden>
						<legend class="wizard-step__legend"><?php esc_html_e( 'Data Kontak', 'fresh-consultant' ); ?></legend>

						<div class="form-grid">
							<div class="form-field" data-field="name">
								<label for="wz-name"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
								<input type="text" id="wz-name" name="name" autocomplete="name" placeholder="<?php esc_attr_e( 'Nama lengkap penanggung jawab', 'fresh-consultant' ); ?>" required aria-describedby="wz-name-error">
								<p class="form-error" id="wz-name-error" data-error></p>
							</div>

							<div class="form-field" data-field="email">
								<label for="wz-email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
								<input type="email" id="wz-email" name="email" autocomplete="email" placeholder="nama@perusahaan.com" required aria-describedby="wz-email-error">
								<p class="form-error" id="wz-email-error" data-error></p>
							</div>

							<div class="form-field" data-field="phone">
								<label for="wz-phone"><?php esc_html_e( 'No HP', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
								<input type="tel" id="wz-phone" name="phone" autocomplete="tel" inputmode="tel" placeholder="08xx xxxx xxxx" required aria-describedby="wz-phone-error">
								<p class="form-error" id="wz-phone-error" data-error></p>
							</div>

							<div class="form-field" data-field="city">
								<label for="wz-city"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?> <span class="required" aria-hidden="true">*</span></label>
								<input type="text" id="wz-city" name="city" autocomplete="address-level2" placeholder="<?php esc_attr_e( 'Kota pelaksanaan', 'fresh-consultant' ); ?>" required aria-describedby="wz-city-error">
								<p class="form-error" id="wz-city-error" data-error></p>
							</div>

							<div class="form-field form-field--full" data-field="message">
								<label for="wz-message"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></label>
								<textarea id="wz-message" name="message" rows="3" placeholder="<?php esc_attr_e( 'Kebutuhan khusus atau jadwal yang diharapkan', 'fresh-consultant' ); ?>" aria-describedby="wz-message-error"></textarea>
								<p class="form-error" id="wz-message-error" data-error></p>
							</div>
						</div>

						<div class="wizard__footer">
							<button class="btn btn--ghost" type="button" data-prev><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
							<button class="btn btn--primary" type="button" data-next>
								<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
								<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</fieldset>

					<fieldset class="wizard-step" data-step="3" hidden>
						<legend class="wizard-step__legend"><?php esc_html_e( 'Konfirmasi Data', 'fresh-consultant' ); ?></legend>

						<dl class="summary" data-summary>
							<div class="summary__row"><dt><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></dt><dd data-summary-for="training">-</dd></div>
							<div class="summary__row"><dt><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></dt><dd data-summary-for="participants">-</dd></div>
							<div class="summary__row"><dt><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?></dt><dd data-summary-for="company">-</dd></div>
							<div class="summary__row"><dt><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?></dt><dd data-summary-for="name">-</dd></div>
							<div class="summary__row"><dt><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></dt><dd data-summary-for="email">-</dd></div>
							<div class="summary__row"><dt><?php esc_html_e( 'No HP', 'fresh-consultant' ); ?></dt><dd data-summary-for="phone">-</dd></div>
							<div class="summary__row"><dt><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></dt><dd data-summary-for="city">-</dd></div>
							<div class="summary__row"><dt><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></dt><dd data-summary-for="message">-</dd></div>
						</dl>

						<div class="form-field form-field--consent" data-field="consent">
							<label class="checkbox">
								<input type="checkbox" id="wz-consent" name="consent" value="1" required aria-describedby="wz-consent-error">
								<span><?php esc_html_e( 'Saya menyetujui data yang dikirim digunakan untuk proses pendaftaran pelatihan.', 'fresh-consultant' ); ?></span>
							</label>
							<p class="form-error" id="wz-consent-error" data-error></p>
						</div>

						<div class="wizard__footer">
							<button class="btn btn--ghost" type="button" data-prev><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
							<button class="btn btn--primary" type="submit" data-submit><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></button>
						</div>
					</fieldset>

					<div class="hp-field" aria-hidden="true">
						<label for="wz-website"><?php esc_html_e( 'Website', 'fresh-consultant' ); ?></label>
						<input type="text" id="wz-website" name="fc_hp" tabindex="-1" autocomplete="off">
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
